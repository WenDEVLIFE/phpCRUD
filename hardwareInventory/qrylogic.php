<?php
require_once("config.php");

class qrylogic {
    
    function selectall($table) {
        global $link;
        $list = array();
        $sql = "SELECT * FROM {$table}";
        $qry = $link->query($sql);
        if($qry){
            while($row = $qry->fetch_assoc()){
                $list[] = $row;
            }
        }
        return $list;
    }

    function select_one($table, $where=array()) {
        global $link;
        $list = array();
        if(count($where) < 3) return $list;

        $field = $where[0];
        $operator = $where[1];
        $value = $link->real_escape_string($where[2]);

        $sql = "SELECT * FROM {$table} WHERE {$field} {$operator} '{$value}'";
        $qry = $link->query($sql);
        if($qry){
            while($row = $qry->fetch_assoc()){
                $list[] = $row;
            }
        }
        return $list;
    }

    // Stock Alert: List components below threshold
    function get_stock_alerts($threshold = 5) {
        global $link;
        $list = array();
        $sql = "SELECT * FROM components WHERE total_stock < $threshold";
        $qry = $link->query($sql);
        if($qry){
            while($row = $qry->fetch_assoc()){
                $list[] = $row;
            }
        }
        return $list;
    }

    function insert($table, $fields=array()) {
        global $link;
        if(empty($fields)) return false;

        $keys = implode(',', array_keys($fields));
        $values = array();
        foreach($fields as $val){
            $values[] = "'" . $link->real_escape_string($val) . "'";
        }
        $value_string = implode(',', $values);

        $sql = "INSERT INTO {$table} ($keys) VALUES ($value_string)";
        return $link->query($sql);
    }

    // Allocate part: Add to allocation and decrement stock
    function allocate_part($comp_id, $project_id, $quantity) {
        global $link;
        
        // 1. Check if stock is sufficient
        $comp = $this->select_one('components', array('comp_id', '=', $comp_id));
        if(empty($comp) || $comp[0]['total_stock'] < $quantity) return false;

        // 2. Insert into allocations
        $sql1 = "INSERT INTO allocations (comp_id, project_id, quantity_used) 
                 VALUES ($comp_id, $project_id, $quantity)";
        
        // 3. Decrement stock
        $sql2 = "UPDATE components SET total_stock = total_stock - $quantity 
                 WHERE comp_id = $comp_id";

        $link->begin_transaction();
        try {
            $link->query($sql1);
            $link->query($sql2);
            $link->commit();
            return true;
        } catch (Exception $e) {
            $link->rollback();
            return false;
        }
    }

    // Decommission project: Return parts and delete project
    function decommission_project($project_id) {
        global $link;
        
        // 1. Get all allocations for this project
        $sql_get = "SELECT comp_id, quantity_used FROM allocations WHERE project_id = $project_id";
        $res = $link->query($sql_get);
        
        $link->begin_transaction();
        try {
            while($row = $res->fetch_assoc()){
                $cid = $row['comp_id'];
                $qty = $row['quantity_used'];
                // 2. Return parts to stock
                $link->query("UPDATE components SET total_stock = total_stock + $qty WHERE comp_id = $cid");
            }
            // 3. Delete project (cascades to allocations)
            $link->query("DELETE FROM projects WHERE project_id = $project_id");
            
            $link->commit();
            return true;
        } catch (Exception $e) {
            $link->rollback();
            return false;
        }
    }
}

$merwin = new qrylogic();
?>
