<?php
session_start();
require_once __DIR__ . "/../model/clubModel.php";

$action = $_GET["action"] ?? "";

// MEMBER CSV EXPORT / IMPORT
if (isset($_SESSION["user_id"]) && $action === "export_members") {
    $rows = getMembers();
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=clubsphere-members-" . date("Y-m-d") . ".csv");
    $out = fopen("php://output", "w");
    fputcsv($out, ["Name", "Email", "Phone", "Role", "Status"]);
    foreach ($rows as $row) fputcsv($out, [$row["name"], $row["email"], $row["phone"], $row["role"], $row["status"]]);
    fclose($out); exit();
}
if (isset($_SESSION["user_id"]) && $action === "import_members" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $imported = 0; $errors = [];
    if (!isset($_FILES["members_csv"]) || $_FILES["members_csv"]["error"] !== UPLOAD_ERR_OK) $errors[] = "Choose a valid CSV file to import.";
    else {
        $handle = fopen($_FILES["members_csv"]["tmp_name"], "r");
        if ($handle) {
            $header = fgetcsv($handle);
            $expected = ["name", "email", "phone", "role", "status"];
            $normalized = array_map(fn($v) => strtolower(trim((string)$v)), $header ?: []);
            if (array_slice($normalized, 0, 5) !== $expected) $errors[] = "CSV columns must be: Name, Email, Phone, Role, Status.";
            else while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 5) continue;
                $member = ["name"=>trim($row[0]), "email"=>trim($row[1]), "phone"=>trim($row[2]), "role"=>trim($row[3]), "status"=>trim($row[4])];
                if ($member["name"] === "" || $member["role"] === "" || !in_array($member["status"], ["Active", "Inactive"]) || ($member["email"] !== "" && !filter_var($member["email"], FILTER_VALIDATE_EMAIL))) continue;
                if (addMember($member)) $imported++;
            }
            fclose($handle);
        }
    }
    if ($imported) $_SESSION["success"] = "$imported member(s) imported successfully.";
    if ($errors) $_SESSION["errors"] = $errors;
    elseif (!$imported) $_SESSION["errors"] = ["No valid member rows were found in the CSV file."];
    header("Location: ../view/members.php"); exit();
}

if ($action === "logout") {
    $_SESSION = [];
    session_destroy();

    header("Location: ../view/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // LOGIN
    if ($action === "login") {
        $username = trim($_POST["username"] ?? "");
        $password = trim($_POST["password"] ?? "");
        $errors = [];

        if ($username === "") {
            $errors[] = "Username cannot be empty.";
        } elseif (strlen($username) < 3) {
            $errors[] = "Username must be at least 3 characters.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters.";
        }

        if (empty($errors)) {
            $user = checkLogin($username, $password);

            if ($user) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];

                setcookie("last_user", $username, time() + (7 * 24 * 60 * 60), "/");

                header("Location: ../view/dashboard.php");
                exit();
            } else {
                $errors[] = "Wrong username or password.";
            }
        }

        $_SESSION["errors"] = $errors;
        header("Location: ../view/login.php");
        exit();
    }

    // REGISTRATION
    if ($action === "register") {
        $user = [
            "username" => trim($_POST["username"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "password" => $_POST["password"] ?? "",
            "confirm_password" => $_POST["confirm_password"] ?? ""
        ];

        $terms = $_POST["terms"] ?? "";
        $errors = [];

        if ($user["username"] === "") {
            $errors[] = "Username cannot be empty.";
        } elseif (strlen($user["username"]) < 3) {
            $errors[] = "Username must be at least 3 characters.";
        }

        if (strlen($user["password"]) < 8) {
            $errors[] = "Password must be at least 8 characters.";
        }

        if ($user["confirm_password"] !== $user["password"]) {
            $errors[] = "Passwords do not match.";
        }

        if (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if ($terms !== "accepted") {
            $errors[] = "You must agree to the terms and conditions.";
        }

        if (empty($errors)) {
            $user["password"] = password_hash($user["password"], PASSWORD_DEFAULT);

            if (registerUser($user)) {
                $_SESSION["success"] = "Registration completed. You can now log in.";
                header("Location: ../view/login.php");
                exit();
            } else {
                $_SESSION["errors"] = ["Username or email already exists."];
            }
        } else {
            $_SESSION["errors"] = $errors;
        }

        header("Location: ../view/register.php");
        exit();
    }

    // RECRUITMENT
    if ($action === "recruitment") {
        if (!isset($_SESSION["user_id"])) {
            header("Location: ../view/login.php");
            exit();
        }

        $roles = $_POST["roles"] ?? [];
        $recruitment = [
            "semester" => trim($_POST["semester"] ?? ""),
            "session" => trim($_POST["session"] ?? ""),
            "recruit_count" => trim($_POST["recruit_count"] ?? ""),
            "roles" => implode(", ", $roles),
            "note" => trim($_POST["note"] ?? "")
        ];

        $errors = [];

        if ($recruitment["semester"] === "") {
            $errors[] = "Semester cannot be empty.";
        }

        if ($recruitment["session"] === "") {
            $errors[] = "Session cannot be empty.";
        }

        if (!is_array($roles) || count($roles) === 0) {
            $errors[] = "Select at least one recruitment role.";
        } else {
            $valid_roles = ["Player", "Caster", "Production"];
            foreach ($roles as $role) {
                if (!in_array($role, $valid_roles)) {
                    $errors[] = "Please select valid recruitment roles.";
                    break;
                }
            }
        }

        if ($recruitment["recruit_count"] !== "" &&
            filter_var($recruitment["recruit_count"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
            $errors[] = "Recruit count must be a positive whole number.";
        }

        if (empty($errors)) {
            if (addRecruitment($recruitment)) {
                $_SESSION["success"] = "Recruitment session added successfully!";
            } else {
                $_SESSION["errors"] = ["Could not save the recruitment session."];
            }
        } else {
            $_SESSION["errors"] = $errors;
        }

        header("Location: ../view/recruitment.php");
        exit();
    }
}


// MEMBER / EVENT / INVENTORY / FUND CRUD
if (isset($_SESSION["user_id"]) && in_array($action, [
    "add_member", "update_member", "delete_member",
    "add_event", "update_event", "delete_event",
    "add_inventory", "update_inventory", "delete_inventory",
    "add_fund", "update_fund", "delete_fund",
    "settings"
])) {
    $redirects = [
        "member" => "../view/members.php",
        "event" => "../view/events.php",
        "inventory" => "../view/inventory.php",
        "fund" => "../view/fund.php",
        "settings" => "../view/settings.php"
    ];

    if ($action === "add_member" || $action === "update_member") {
        $member = [
            "id" => (int)($_POST["id"] ?? 0),
            "name" => trim($_POST["name"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
            "role" => trim($_POST["role"] ?? ""),
            "status" => trim($_POST["status"] ?? "")
        ];
        $errors = [];
        if ($member["name"] === "") $errors[] = "Member name cannot be empty.";
        if ($member["email"] !== "" && !filter_var($member["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
        if (!in_array($member["status"], ["Active", "Inactive"])) $errors[] = "Select a valid member status.";
        if ($member["role"] === "") $errors[] = "Member role cannot be empty.";
        if (!empty($errors)) $_SESSION["errors"] = $errors;
        elseif ($action === "add_member" ? addMember($member) : updateMember($member)) $_SESSION["success"] = "Member saved successfully.";
        else $_SESSION["errors"] = ["Could not save the member."];
        header("Location: " . $redirects["member"]); exit();
    }

    if ($action === "delete_member") {
        if (deleteMember((int)($_POST["id"] ?? 0))) $_SESSION["success"] = "Member deleted.";
        else $_SESSION["errors"] = ["Could not delete the member."];
        header("Location: " . $redirects["member"]); exit();
    }

    if ($action === "add_event" || $action === "update_event") {
        $event = [
            "id" => (int)($_POST["id"] ?? 0),
            "title" => trim($_POST["title"] ?? ""),
            "event_date" => trim($_POST["event_date"] ?? ""),
            "location" => trim($_POST["location"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "status" => trim($_POST["status"] ?? "")
        ];
        $errors = [];
        if ($event["title"] === "") $errors[] = "Event title cannot be empty.";
        if ($event["event_date"] === "" || strtotime($event["event_date"]) === false) $errors[] = "Enter a valid event date.";
        if (!in_array($event["status"], ["Upcoming", "Completed", "Cancelled"])) $errors[] = "Select a valid event status.";
        if (!empty($errors)) $_SESSION["errors"] = $errors;
        elseif ($action === "add_event" ? addEvent($event) : updateEvent($event)) $_SESSION["success"] = "Event saved successfully.";
        else $_SESSION["errors"] = ["Could not save the event."];
        header("Location: " . $redirects["event"]); exit();
    }

    if ($action === "delete_event") {
        if (deleteEvent((int)($_POST["id"] ?? 0))) $_SESSION["success"] = "Event deleted.";
        else $_SESSION["errors"] = ["Could not delete the event."];
        header("Location: " . $redirects["event"]); exit();
    }

    if ($action === "add_inventory" || $action === "update_inventory") {
        $item = [
            "id" => (int)($_POST["id"] ?? 0),
            "item_name" => trim($_POST["item_name"] ?? ""),
            "category" => trim($_POST["category"] ?? ""),
            "quantity" => trim($_POST["quantity"] ?? ""),
            "item_condition" => trim($_POST["item_condition"] ?? ""),
            "notes" => trim($_POST["notes"] ?? "")
        ];
        $errors = [];
        if ($item["item_name"] === "") $errors[] = "Item name cannot be empty.";
        if (filter_var($item["quantity"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) $errors[] = "Quantity must be a whole number, 0 or more.";
        if (!in_array($item["item_condition"], ["Good", "Fair", "Needs Repair"])) $errors[] = "Select a valid condition.";
        $item["quantity"] = (int)$item["quantity"];
        if (!empty($errors)) $_SESSION["errors"] = $errors;
        elseif ($action === "add_inventory" ? addInventoryItem($item) : updateInventoryItem($item)) $_SESSION["success"] = "Inventory item saved.";
        else $_SESSION["errors"] = ["Could not save the inventory item."];
        header("Location: " . $redirects["inventory"]); exit();
    }

    if ($action === "delete_inventory") {
        if (deleteInventoryItem((int)($_POST["id"] ?? 0))) $_SESSION["success"] = "Inventory item deleted.";
        else $_SESSION["errors"] = ["Could not delete the inventory item."];
        header("Location: " . $redirects["inventory"]); exit();
    }

    if ($action === "add_fund" || $action === "update_fund") {
        $entry = [
            "id" => (int)($_POST["id"] ?? 0),
            "transaction_type" => trim($_POST["transaction_type"] ?? ""),
            "amount" => trim($_POST["amount"] ?? ""),
            "product_name" => trim($_POST["product_name"] ?? ""),
            "quantity" => trim($_POST["quantity"] ?? "1"),
            "unit_price" => trim($_POST["unit_price"] ?? ""),
            "description" => trim($_POST["description"] ?? ""),
            "transaction_date" => trim($_POST["transaction_date"] ?? "")
        ];
        $errors = [];
        if (!in_array($entry["transaction_type"], ["Income", "Expense"])) $errors[] = "Select Income or Expense.";
        if ($entry["product_name"] !== "" || $entry["unit_price"] !== "") {
            if (!is_numeric($entry["quantity"]) || (float)$entry["quantity"] <= 0 || !is_numeric($entry["unit_price"]) || (float)$entry["unit_price"] <= 0) $errors[] = "Product quantity and unit price must be greater than 0.";
            else $entry["amount"] = (float)$entry["quantity"] * (float)$entry["unit_price"];
        }
        if (!is_numeric($entry["amount"]) || (float)$entry["amount"] <= 0) $errors[] = "Amount must be greater than 0.";
        if ($entry["description"] === "") $errors[] = "Description cannot be empty.";
        if ($entry["transaction_date"] === "" || strtotime($entry["transaction_date"]) === false) $errors[] = "Enter a valid transaction date.";
        $entry["amount"] = (float)$entry["amount"];
        if (!empty($errors)) $_SESSION["errors"] = $errors;
        elseif ($action === "add_fund" ? addFundTransaction($entry) : updateFundTransaction($entry)) $_SESSION["success"] = "Fund transaction saved.";
        else $_SESSION["errors"] = ["Could not save the fund transaction."];
        header("Location: " . $redirects["fund"]); exit();
    }

    if ($action === "delete_fund") {
        if (deleteFundTransaction((int)($_POST["id"] ?? 0))) $_SESSION["success"] = "Fund transaction deleted.";
        else $_SESSION["errors"] = ["Could not delete the fund transaction."];
        header("Location: " . $redirects["fund"]); exit();
    }

    if ($action === "settings" && $_SERVER["REQUEST_METHOD"] === "POST") {
        $user = getUserById((int)$_SESSION["user_id"]);
        $settings_action = $_POST["settings_action"] ?? "";
        $errors = [];
        if (!$user) $errors[] = "Account could not be found.";
        elseif ($settings_action === "username") {
            $new_username = trim($_POST["username"] ?? "");
            if (strlen($new_username) < 3) $errors[] = "Username must be at least 3 characters.";
            if (empty($errors) && updateUsername($user["id"], $new_username)) {
                $_SESSION["username"] = $new_username;
                $_SESSION["success"] = "Username updated successfully.";
            } elseif (empty($errors)) $errors[] = "Could not update username. It may already be in use.";
        } elseif ($settings_action === "profile_image") {
            if (!isset($_FILES["profile_image"]) || $_FILES["profile_image"]["error"] !== UPLOAD_ERR_OK) $errors[] = "Choose an image to upload.";
            else {
                $tmp = $_FILES["profile_image"]["tmp_name"];
                $info = @getimagesize($tmp);
                $mime = $info["mime"] ?? "";
                $extensions = ["image/jpeg"=>"jpg", "image/png"=>"png", "image/webp"=>"webp"];
                if (!$info || !isset($extensions[$mime]) || $_FILES["profile_image"]["size"] > 3 * 1024 * 1024) $errors[] = "Upload a JPG, PNG or WEBP image under 3 MB.";
                else {
                    $dir = __DIR__ . "/../assets/uploads";
                    if (!is_dir($dir)) mkdir($dir, 0755, true);
                    $filename = "profile_" . (int)$_SESSION["user_id"] . "_" . time() . "." . $extensions[$mime];
                    if (move_uploaded_file($tmp, $dir . "/" . $filename) && updateProfileImage((int)$_SESSION["user_id"], $filename)) $_SESSION["success"] = "Profile picture updated.";
                    else $errors[] = "Could not save the profile picture.";
                }
            }
        } elseif ($settings_action === "password") {
            $current_password = $_POST["current_password"] ?? "";
            $new_password = $_POST["new_password"] ?? "";
            $confirm_password = $_POST["confirm_password"] ?? "";
            if (!password_verify($current_password, $user["password"])) $errors[] = "Current password is incorrect.";
            if (strlen($new_password) < 8) $errors[] = "New password must be at least 8 characters.";
            if ($new_password !== $confirm_password) $errors[] = "New passwords do not match.";
            if (empty($errors) && updatePassword($user["id"], password_hash($new_password, PASSWORD_DEFAULT))) $_SESSION["success"] = "Password reset successfully.";
            elseif (empty($errors)) $errors[] = "Could not update password.";
        } else $errors[] = "Invalid settings request.";
        if (!empty($errors)) $_SESSION["errors"] = $errors;
        header("Location: " . $redirects["settings"]); exit();
    }
}

header("Location: ../view/login.php");
exit();
?>
