<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit(); }

// ── DATABASE CONFIG (XAMPP defaults) ──────────────────
$conn = new mysqli('localhost', 'root', '', 'hostel_grocery');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $conn->connect_error]);
    exit();
}
$conn->set_charset('utf8');

$action = $_GET['action'] ?? '';
$body   = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($action) {
    case 'signup':   doSignup($conn, $body);   break;
    case 'login':    doLogin($conn, $body);    break;
    case 'products': getProducts($conn);       break;
    case 'order':    placeOrder($conn, $body); break;
    case 'history':  getHistory($conn);        break;
    default:         echo json_encode(['success' => false, 'message' => 'Unknown action']);
}
$conn->close();

// ── SIGNUP ────────────────────────────────────────────
function doSignup($conn, $d) {
    $name   = trim($d['name']        ?? '');
    $email  = trim($d['email']       ?? '');
    $pass   = $d['password']         ?? '';
    $phone  = trim($d['phone']       ?? '');
    $room   = trim($d['room_number'] ?? '');
    $hostel = trim($d['hostel_name'] ?? '');

    if (!$name || !$email || !$pass) {
        echo json_encode(['success'=>false,'message'=>'Name, email and password required']); return;
    }
    $st = $conn->prepare('SELECT id FROM users WHERE email=?');
    $st->bind_param('s', $email); $st->execute();
    if ($st->get_result()->num_rows > 0) {
        echo json_encode(['success'=>false,'message'=>'Email already registered. Please login.']); return;
    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $st = $conn->prepare('INSERT INTO users (name,email,password,phone,room_number,hostel_name) VALUES (?,?,?,?,?,?)');
    $st->bind_param('ssssss', $name, $email, $hash, $phone, $room, $hostel);
    if ($st->execute()) {
        $user = ['id'=>$conn->insert_id,'name'=>$name,'email'=>$email,'phone'=>$phone,'room_number'=>$room,'hostel_name'=>$hostel];
        echo json_encode(['success'=>true,'user'=>$user]);
    } else {
        echo json_encode(['success'=>false,'message'=>'Signup failed']);
    }
}

// ── LOGIN ─────────────────────────────────────────────
function doLogin($conn, $d) {
    $email = trim($d['email']    ?? '');
    $pass  = $d['password'] ?? '';
    if (!$email || !$pass) {
        echo json_encode(['success'=>false,'message'=>'Email and password required']); return;
    }
    $st = $conn->prepare('SELECT * FROM users WHERE email=?');
    $st->bind_param('s', $email); $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if (!$row) {
        echo json_encode(['success'=>false,'message'=>'No account found with this email']); return;
    }
    if (!password_verify($pass, $row['password'])) {
        echo json_encode(['success'=>false,'message'=>'Incorrect password']); return;
    }
    unset($row['password']);
    echo json_encode(['success'=>true,'user'=>$row]);
}

// ── PRODUCTS ──────────────────────────────────────────
function getProducts($conn) {
    $res = $conn->query('SELECT * FROM products ORDER BY category, name');
    $list = [];
    while ($r = $res->fetch_assoc()) $list[] = $r;
    echo json_encode(['success'=>true,'products'=>$list]);
}

// ── PLACE ORDER ───────────────────────────────────────
function placeOrder($conn, $d) {
    $uid     = intval($d['user_id']        ?? 0);
    $items   = $d['items']                 ?? [];
    $total   = floatval($d['total_amount'] ?? 0);
    $address = trim($d['address']          ?? '');
    $payment = trim($d['payment_method']   ?? 'cod');

    if (!$items || !$address) {
        echo json_encode(['success'=>false,'message'=>'Missing order data']); return;
    }
    $conn->begin_transaction();
    try {
        $st = $conn->prepare('INSERT INTO orders (user_id,total_amount,address,payment_method) VALUES (?,?,?,?)');
        $st->bind_param('idss', $uid, $total, $address, $payment);
        $st->execute();
        $oid = $conn->insert_id;

        $st2 = $conn->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
        foreach ($items as $item) {
            $pid = intval($item['id']); $qty = intval($item['qty']); $price = floatval($item['price']);
            $st2->bind_param('iiid', $oid, $pid, $qty, $price);
            $st2->execute();
        }
        $conn->commit();
        echo json_encode(['success'=>true,'orderId'=>'HM'.str_pad($oid,6,'0',STR_PAD_LEFT)]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success'=>false,'message'=>'Order failed: '.$e->getMessage()]);
    }
}

// ── ORDER HISTORY ─────────────────────────────────────
function getHistory($conn) {
    $uid = intval($_GET['user_id'] ?? 0);
    $st = $conn->prepare(
        'SELECT o.*, GROUP_CONCAT(p.name SEPARATOR ", ") as items
         FROM orders o
         LEFT JOIN order_items oi ON o.id=oi.order_id
         LEFT JOIN products p ON oi.product_id=p.id
         WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC'
    );
    $st->bind_param('i', $uid); $st->execute();
    $res = $st->get_result(); $list = [];
    while ($r = $res->fetch_assoc()) $list[] = $r;
    echo json_encode(['success'=>true,'orders'=>$list]);
}
?>
