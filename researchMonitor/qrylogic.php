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

    // Custom query for dashboard to join tables
    function get_dashboard_data($search_term = "", $filter_by = "status") {
        global $link;
        $list = array();
        $sql = "SELECT m.*, j.journal_name, j.indexing 
                FROM manuscripts m 
                LEFT JOIN journals j ON m.journal_id = j.journal_id";
        
        if(!empty($search_term)){
            $search_term = $link->real_escape_string($search_term);
            if($filter_by == "indexing"){
                $sql .= " WHERE j.indexing LIKE '%$search_term%'";
            } else {
                $sql .= " WHERE m.status LIKE '%$search_term%'";
            }
        }
        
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

    function update($table, $fields=array(), $where=array()) {
        global $link;
        if(empty($fields) || count($where) < 3) return false;

        $update_parts = array();
        foreach($fields as $key => $val){
            $val = $link->real_escape_string($val);
            $update_parts[] = "{$key} = '{$val}'";
        }
        $set_string = implode(', ', $update_parts);

        $w_field = $where[0];
        $w_op    = $where[1];
        $w_val   = $link->real_escape_string($where[2]);

        $sql = "UPDATE {$table} SET {$set_string} WHERE {$w_field} {$w_op} '{$w_val}'";
        return $link->query($sql);
    }

    function delete($table, $where=array()) {
        global $link;
        if(count($where) < 3) return false;

        $field = $where[0];
        $operator = $where[1];
        $value = $link->real_escape_string($where[2]);

        $sql = "DELETE FROM {$table} WHERE {$field} {$operator} '{$value}'";
        return $link->query($sql);
    }
}

$merwin = new qrylogic();
?>
