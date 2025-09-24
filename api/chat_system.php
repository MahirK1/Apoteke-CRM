<?php
// api/chat.php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

// Ensure user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

switch($method) {
    case 'GET':
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'groups':
                    handleGetGroups($db);
                    break;
                case 'messages':
                    handleGetMessages($db);
                    break;
                case 'unread_count':
                    handleGetUnreadCount($db);
                    break;
                default:
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Invalid action']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action parameter required']);
        }
        break;
    case 'POST':
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'send_message':
                    handleSendMessage($db);
                    break;
                case 'create_group':
                    handleCreateGroup($db);
                    break;
                case 'mark_read':
                    handleMarkRead($db);
                    break;
                default:
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Invalid action']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action parameter required']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function handleGetGroups($db) {
    try {
        $stmt = $db->prepare("
            SELECT g.*, 
                   COUNT(gm.user_id) as member_count,
                   (SELECT COUNT(*) FROM messages m 
                    WHERE m.group_id = g.id 
                    AND m.sender_id != ? 
                    AND m.is_read = 0) as unread_count,
                   (SELECT m.message 
                    FROM messages m 
                    WHERE m.group_id = g.id 
                    ORDER BY m.sent_at DESC 
                    LIMIT 1) as last_message,
                   (SELECT m.sent_at 
                    FROM messages m 
                    WHERE m.group_id = g.id 
                    ORDER BY m.sent_at DESC 
                    LIMIT 1) as last_message_time
            FROM chat_groups g
            JOIN chat_group_members gm ON g.id = gm.group_id
            WHERE gm.user_id = ?
            GROUP BY g.id
            ORDER BY last_message_time DESC
        ");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
        $groups = $stmt->fetchAll();
        
        // Add member info for each group
        foreach ($groups as &$group) {
            if ($group['tip'] === 'privatni') {
                $memberStmt = $db->prepare("
                    SELECT u.id, u.ime, u.prezime 
                    FROM users u 
                    JOIN chat_group_members gm ON u.id = gm.user_id 
                    WHERE gm.group_id = ? AND u.id != ?
                ");
                $memberStmt->execute([$group['id'], $_SESSION['user_id']]);
                $otherMember = $memberStmt->fetch();
                
                if ($otherMember) {
                    $group['naziv'] = $otherMember['ime'] . ' ' . $otherMember['prezime'];
                    $group['other_user'] = $otherMember;
                }
            }
        }
        
        echo json_encode(['success' => true, 'data' => $groups]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleGetMessages($db) {
    try {
        if (!isset($_GET['group_id'])) {
            echo json_encode(['success' => false, 'message' => 'Group ID is required']);
            return;
        }
        
        $group_id = $_GET['group_id'];
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        $offset = ($page - 1) * $limit;
        
        // Verify user is member of this group
        $memberStmt = $db->prepare("SELECT 1 FROM chat_group_members WHERE group_id = ? AND user_id = ?");
        $memberStmt->execute([$group_id, $_SESSION['user_id']]);
        if (!$memberStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access to this group']);
            return;
        }
        
        $stmt = $db->prepare("
            SELECT m.*, u.ime, u.prezime,
                   CASE WHEN m.sender_id = ? THEN 1 ELSE 0 END as is_own_message
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE m.group_id = ?
            ORDER BY m.sent_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$_SESSION['user_id'], $group_id, $limit, $offset]);
        $messages = $stmt->fetchAll();
        
        // Reverse to show oldest first
        $messages = array_reverse($messages);
        
        echo json_encode(['success' => true, 'data' => $messages]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleSendMessage($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['group_id']) || empty($input['message'])) {
            echo json_encode(['success' => false, 'message' => 'Group ID and message are required']);
            return;
        }
        
        $group_id = $input['group_id'];
        $message = trim($input['message']);
        
        // Verify user is member of this group
        $memberStmt = $db->prepare("SELECT 1 FROM chat_group_members WHERE group_id = ? AND user_id = ?");
        $memberStmt->execute([$group_id, $_SESSION['user_id']]);
        if (!$memberStmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access to this group']);
            return;
        }
        
        $stmt = $db->prepare("INSERT INTO messages (sender_id, group_id, message, message_type) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([
            $_SESSION['user_id'],
            $group_id,
            $message,
            $input['message_type'] ?? 'text'
        ]);
        
        if ($result) {
            $newId = $db->lastInsertId();
            
            // Get the sent message with sender info
            $msgStmt = $db->prepare("
                SELECT m.*, u.ime, u.prezime 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE m.id = ?
            ");
            $msgStmt->execute([$newId]);
            $sentMessage = $msgStmt->fetch();
            
            echo json_encode(['success' => true, 'message' => 'Message sent', 'data' => $sentMessage]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send message']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleCreateGroup($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['other_user_id'])) {
            // Create private chat with another user
            $other_user_id = $input['other_user_id'];
            
            // Check if private group already exists
            $existingStmt = $db->prepare("
                SELECT g.id FROM chat_groups g
                JOIN chat_group_members gm1 ON g.id = gm1.group_id
                JOIN chat_group_members gm2 ON g.id = gm2.group_id
                WHERE g.tip = 'privatni' 
                AND gm1.user_id = ? 
                AND gm2.user_id = ?
            ");
            $existingStmt->execute([$_SESSION['user_id'], $other_user_id]);
            $existingGroup = $existingStmt->fetch();
            
            if ($existingGroup) {
                echo json_encode(['success' => true, 'group_id' => $existingGroup['id'], 'message' => 'Private chat already exists']);
                return;
            }
            
            // Create new private group
            $db->beginTransaction();
            
            $stmt = $db->prepare("INSERT INTO chat_groups (naziv, tip, created_by) VALUES (?, 'privatni', ?)");
            $stmt->execute(['Private Chat', $_SESSION['user_id']]);
            $group_id = $db->lastInsertId();
            
            // Add both users to the group
            $memberStmt = $db->prepare("INSERT INTO chat_group_members (group_id, user_id) VALUES (?, ?)");
            $memberStmt->execute([$group_id, $_SESSION['user_id']]);
            $memberStmt->execute([$group_id, $other_user_id]);
            
            $db->commit();
            
            echo json_encode(['success' => true, 'group_id' => $group_id, 'message' => 'Private chat created']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Other user ID is required for private chat']);
        }
        
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleMarkRead($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['group_id'])) {
            echo json_encode(['success' => false, 'message' => 'Group ID is required']);
            return;
        }
        
        $group_id = $input['group_id'];
        
        // Mark all messages in this group as read (except own messages)
        $stmt = $db->prepare("UPDATE messages SET is_read = 1 WHERE group_id = ? AND sender_id != ?");
        $result = $stmt->execute([$group_id, $_SESSION['user_id']]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Messages marked as read']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to mark messages as read']);
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleGetUnreadCount($db) {
    try {
        $stmt = $db->prepare("
            SELECT COUNT(*) as total_unread
            FROM messages m
            JOIN chat_group_members gm ON m.group_id = gm.group_id
            WHERE gm.user_id = ? 
            AND m.sender_id != ? 
            AND m.is_read = 0
        ");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
        $result = $stmt->fetch();
        
        echo json_encode(['success' => true, 'unread_count' => (int)$result['total_unread']]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>