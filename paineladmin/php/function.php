<?php
function countTable($conn, $sql) {
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}
?>