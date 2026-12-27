<?php
require_once __DIR__ . "/db.php";

function registerUser($user)
{
    $conn = connectDB();

    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $user["username"], $user["email"], $user["password"]);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $ok;
}

function checkLogin($username, $password)
{
    $conn = connectDB();

    $stmt = mysqli_prepare($conn, "SELECT id, username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($row && password_verify($password, $row["password"])) {
        return $row;
    }

    return false;
}

function addRecruitment($recruitment)
{
    $conn = connectDB();

    $stmt = mysqli_prepare($conn, "INSERT INTO recruitment_sessions (semester, session_name, recruit_count, roles, note) VALUES (?, ?, ?, ?, ?)");
    $recruit_count = $recruitment["recruit_count"] === "" ? 0 : (int)$recruitment["recruit_count"];

    mysqli_stmt_bind_param(
        $stmt,
        "ssiss",
        $recruitment["semester"],
        $recruitment["session"],
        $recruit_count,
        $recruitment["roles"],
        $recruitment["note"]
    );
    $ok = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $ok;
}

function getRecruitments()
{
    $conn = connectDB();

    $result = mysqli_query($conn, "SELECT id, semester, session_name, recruit_count, roles, note, created_at FROM recruitment_sessions ORDER BY id DESC");

    $sessions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sessions[] = $row;
    }

    mysqli_close($conn);

    return $sessions;
}

function getTotalMembers()
{
    $conn = connectDB();

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM club_members");
    $row = mysqli_fetch_assoc($result);

    mysqli_close($conn);

    return $row["total"] ?? 0;
}


// MEMBERS
function addMember($member)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO club_members (name, email, phone, role, status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $member["name"], $member["email"], $member["phone"], $member["role"], $member["status"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getMembers()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM club_members ORDER BY id DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function getMember($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM club_members WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

function updateMember($member)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE club_members SET name=?, email=?, phone=?, role=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $member["name"], $member["email"], $member["phone"], $member["role"], $member["status"], $member["id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteMember($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM club_members WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// EVENTS
function addEvent($event)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO events (title, event_date, location, description, status) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $event["title"], $event["event_date"], $event["location"], $event["description"], $event["status"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getEvents()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC, id DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function getEvent($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

function updateEvent($event)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE events SET title=?, event_date=?, location=?, description=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $event["title"], $event["event_date"], $event["location"], $event["description"], $event["status"], $event["id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteEvent($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM events WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// INVENTORY
function addInventoryItem($item)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO inventory (item_name, category, quantity, item_condition, notes) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssiss", $item["item_name"], $item["category"], $item["quantity"], $item["item_condition"], $item["notes"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getInventory()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM inventory ORDER BY id DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function getInventoryItem($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM inventory WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

function updateInventoryItem($item)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE inventory SET item_name=?, category=?, quantity=?, item_condition=?, notes=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssissi", $item["item_name"], $item["category"], $item["quantity"], $item["item_condition"], $item["notes"], $item["id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteInventoryItem($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM inventory WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// FUND TRANSACTIONS
function addFundTransaction($entry)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO fund_transactions (transaction_type, amount, description, transaction_date, product_name, quantity, unit_price) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $product = $entry["product_name"] ?? ""; $quantity = (float)($entry["quantity"] ?? 1); $unit_price = (float)($entry["unit_price"] ?? $entry["amount"]);
    mysqli_stmt_bind_param($stmt, "sdsssdd", $entry["transaction_type"], $entry["amount"], $entry["description"], $entry["transaction_date"], $product, $quantity, $unit_price);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getFundTransactions()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM fund_transactions ORDER BY transaction_date DESC, id DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    mysqli_close($conn);
    return $rows;
}

function getFundBalance()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(CASE WHEN transaction_type='Income' THEN amount ELSE -amount END), 0) AS balance FROM fund_transactions");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row["balance"] ?? 0;
}

function getFundTransaction($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM fund_transactions WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

function updateFundTransaction($entry)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE fund_transactions SET transaction_type=?, amount=?, description=?, transaction_date=?, product_name=?, quantity=?, unit_price=? WHERE id=?");
    $product = $entry["product_name"] ?? ""; $quantity = (float)($entry["quantity"] ?? 1); $unit_price = (float)($entry["unit_price"] ?? $entry["amount"]);
    mysqli_stmt_bind_param($stmt, "sdsssddi", $entry["transaction_type"], $entry["amount"], $entry["description"], $entry["transaction_date"], $product, $quantity, $unit_price, $entry["id"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function deleteFundTransaction($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM fund_transactions WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// SETTINGS

function getUserById($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

function updateUsername($id, $username)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE users SET username=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $username, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function updatePassword($id, $password_hash)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $password_hash, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function updateProfileImage($id, $filename) {
    $conn = connectDB(); $stmt = mysqli_prepare($conn, "UPDATE users SET profile_image=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $filename, $id); $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt); mysqli_close($conn); return $ok;
}
function getProfileImage($id) {
    $conn = connectDB(); $stmt = mysqli_prepare($conn, "SELECT profile_image FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt); mysqli_close($conn); return $row["profile_image"] ?? "";
}
