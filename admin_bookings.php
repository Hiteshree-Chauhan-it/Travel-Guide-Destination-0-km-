<?php
// admin_bookings.php
require_once 'admin_config.php';

// -------------------- BASIC AUTH --------------------
if (!isset($_SERVER['PHP_AUTH_USER'])) {
    header('WWW-Authenticate: Basic realm="Admin Panel"');
    header('HTTP/1.0 401 Unauthorized');
    echo "Authentication required.";
    exit;
}

if ($_SERVER['PHP_AUTH_USER'] !== ADMIN_USER || $_SERVER['PHP_AUTH_PW'] !== ADMIN_PASS) {
    header('WWW-Authenticate: Basic realm="Admin Panel"');
    header('HTTP/1.0 401 Unauthorized');
    echo "Invalid credentials.";
    exit;
}

// -------------------- DB CONNECTION --------------------
require_once 'db_booking.php';  // gives $conn_bookings
require_once 'db.php';          // gives $conn (users DB)

// -------------------- SESSION + CSRF --------------------
session_start();
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(20));
}
$csrf = $_SESSION['csrf'];

// -------------------- DELETE RECORD --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && isset($_POST['table'])) {

    if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
        exit("CSRF validation failed.");
    }

    $delete_id = intval($_POST['delete_id']);
    $table = $_POST['table'] === 'personalized_trips' ? 'personalized_trips' : 'bookings';

    if ($table === 'bookings') {
        $stmt = $conn_bookings->prepare("DELETE FROM bookings WHERE id = ?");
    } else {
        $stmt = $conn->prepare("DELETE FROM personalized_trips WHERE id = ?");
    }

    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_bookings.php?deleted=1&table=$table");
    exit;
}

// -------------------- BOOKINGS SECTION --------------------
$q = $_GET['q'] ?? "";
$destination = $_GET['destination'] ?? "";

$query = "SELECT * FROM bookings WHERE 1";
$params = [];
$types = "";

if (!empty($q)) {
    $query .= " AND (name LIKE ? OR phone LIKE ? OR interests LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}

if (!empty($destination)) {
    $query .= " AND destination = ?";
    $params[] = $destination;
    $types .= "s";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn_bookings->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// get distinct destinations
$destList = $conn_bookings->query("SELECT DISTINCT destination FROM bookings ORDER BY destination");

// -------------------- PERSONALIZED TRIPS SECTION --------------------
$pers_q = $_GET['pq'] ?? "";
$pers_destination = $_GET['pdestination'] ?? "";

$pers_query = "SELECT * FROM personalized_trips WHERE 1";
$pers_params = [];
$pers_types = "";

if (!empty($pers_q)) {
    $pers_query .= " AND (name LIKE ? OR phone LIKE ? OR interests LIKE ?)";
    $like = "%$pers_q%";
    $pers_params[] = $like; $pers_params[] = $like; $pers_params[] = $like;
    $pers_types .= "sss";
}

if (!empty($pers_destination)) {
    $pers_query .= " AND destination = ?";
    $pers_params[] = $pers_destination;
    $pers_types .= "s";
}

$pers_query .= " ORDER BY created_at DESC";

$pers_stmt = $conn->prepare($pers_query);
if (!empty($pers_params)) {
    $pers_stmt->bind_param($pers_types, ...$pers_params);
}
$pers_stmt->execute();
$pers_result = $pers_stmt->get_result();

// get distinct destinations for personalized trips
$persDestList = $conn->query("SELECT DISTINCT destination FROM personalized_trips ORDER BY destination");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel — Bookings & Personalized Trips</title>
<style>
body { font-family: Arial; background: #f5f7fa; margin:0; padding:20px; }
h1 { margin-bottom:20px; color:#0ea5a4; }
table { width:100%; border-collapse: collapse; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-bottom:40px; }
th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
th { background:#0ea5a4; color:#fff; }
tr:hover { background:#f1f7f7; }
.filter-box { margin-bottom:15px; }
input, select { padding:8px; border:1px solid #ccc; border-radius:5px; }
.btn { padding:7px 14px; background:#0ea5a4; color:white; border:none; border-radius:5px; cursor:pointer; }
.btn-danger { background:#e74c3c; }
.success { padding:10px; background:#d4ffe6; border-left:4px solid #00b862; margin-bottom:15px; }
</style>
</head>
<body>
<h1 style="text-align: center;">Admin Panel</h1>
<h1>Trips Bookings</h1>

<?php if (isset($_GET['deleted']) && $_GET['table'] === 'bookings'): ?>
<div class="success">✅ Booking deleted successfully.</div>
<?php endif; ?>

<div class="filter-box">
    <form method="get">
        <input type="text" name="q" placeholder="Search by name/phone/interests" value="<?=htmlspecialchars($q)?>">
        <select name="destination">
            <option value="">All Destinations</option>
            <?php while ($d = $destList->fetch_assoc()): ?>
                <option value="<?=$d['destination']?>" <?=($destination == $d['destination'])?'selected':''?>><?=$d['destination']?></option>
            <?php endwhile; ?>
        </select>
        <button class="btn" type="submit">Search</button>
    </form>
</div>

<table>
<tr>
<th>ID</th>
<th>Destination</th>
<th>Name</th>
<th>Phone</th>
<th>Interests</th>
<th>IP</th>
<th>Date</th>
<th>Action</th>
</tr>
<?php if ($result->num_rows === 0): ?>
<tr><td colspan="8" style="text-align:center;">No bookings found.</td></tr>
<?php else: ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?=$row['id']?></td>
<td><?=$row['destination']?></td>
<td><?=$row['name']?></td>
<td><?=$row['phone']?></td>
<td><?=nl2br($row['interests'])?></td>
<td><?=$row['user_ip']?></td>
<td><?=$row['created_at']?></td>
<td>
<form method="post" onsubmit="return confirm('Delete this booking?')">
<input type="hidden" name="delete_id" value="<?=$row['id']?>">
<input type="hidden" name="csrf" value="<?=$csrf?>">
<input type="hidden" name="table" value="bookings">
<button class="btn btn-danger" type="submit">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</table>

<hr>

<h1>Personalized Trips Bookings</h1>

<?php if (isset($_GET['deleted']) && $_GET['table'] === 'personalized_trips'): ?>
<div class="success">✅ Personalized trip deleted successfully.</div>
<?php endif; ?>

<div class="filter-box">
<form method="get">
<input type="text" name="pq" placeholder="Search by name/phone/interests" value="<?=htmlspecialchars($pers_q)?>">
<select name="pdestination">
<option value="">All Destinations</option>
<?php while ($d = $persDestList->fetch_assoc()): ?>
<option value="<?=$d['destination']?>" <?=($pers_destination == $d['destination'])?'selected':''?>><?=$d['destination']?></option>
<?php endwhile; ?>
</select>
<button class="btn" type="submit">Search</button>
</form>
</div>

<table>
<tr>
<th>ID</th>
<th>User ID</th>
<th>Name</th>
<th>Phone</th>
<th>Destination</th>
<th>Days</th>
<th>Budget</th>
<th>Interests</th>
<th>Date</th>
<th>Action</th>
</tr>
<?php if ($pers_result->num_rows == 0): ?>
<tr><td colspan="10" style="text-align:center;">No personalized trip requests found.</td></tr>
<?php else: ?>
<?php while ($p = $pers_result->fetch_assoc()): ?>
<tr>
<td><?=$p['id']?></td>
<td><?=$p['user_id']?></td>
<td><?=$p['name']?></td>
<td><?=$p['phone']?></td>
<td><?=$p['destination']?></td>
<td><?=$p['days']?></td>
<td><?=$p['budget']?></td>
<td><?=nl2br($p['interests'])?></td>
<td><?=$p['created_at']?></td>
<td>
<form method="post" onsubmit="return confirm('Delete this trip?')">
<input type="hidden" name="delete_id" value="<?=$p['id']?>">
<input type="hidden" name="csrf" value="<?=$csrf?>">
<input type="hidden" name="table" value="personalized_trips">
<button class="btn btn-danger" type="submit">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</table>

</body>
</html>
