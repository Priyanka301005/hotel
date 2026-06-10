<?php
   $hname= 'localhost' ;
   $uname= 'root' ;
   $pass= '';
   $db= 'hotel';


   $con= mysqli_connect($hname,$uname,$pass,$db);

   if(!$con)
   {
    die("cannot  connect to database".mysqli_connect_error());
   }


   function filteration($data) 
{
    if (!is_array($data)) {
        return [];
    }
    foreach ($data as $key => $value) {
        if (is_string($value)) {
            $value = trim($value);
            $value = stripslashes($value);
            $value = strip_tags($value);
            $value = htmlspecialchars($value);
        }
        $data[$key] = $value;
    }
    return $data;
}



  function select($sql, $values, $datatypes)
   {
    global $con; // Ensure $con is accessible within the function

    if ($stmt = mysqli_prepare($con, $sql)) {
        // Convert $values to references
        $refs = [];
        foreach ($values as $key => $value) {
            $refs[$key] = &$values[$key];
        }

        // Combine $stmt, $datatypes, and $refs for binding
        $params = array_merge([$stmt, $datatypes], $refs);
        call_user_func_array('mysqli_stmt_bind_param', $params);

        if (mysqli_stmt_execute($stmt)) {
            $res = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        } else {
            mysqli_stmt_close($stmt);
            die("query cannot be executed - select");
        }
    } else {
        die("query cannot be prepared - select");
    }
   }

   function update($sql, $values, $datatypes) {
    global $con;
    // Ensure $con is accessible within the function
    if ($stmt = mysqli_prepare($con, $sql)) {
        // Convert $values to references
        $refs = [];
        foreach ($values as $key => $value) {
            $refs[$key] = &$values[$key];
        }
        // Combine $stmt, $datatypes, and $refs for binding
        $params = array_merge([$stmt, $datatypes], $refs);
        call_user_func_array('mysqli_stmt_bind_param', $params);
        if (mysqli_stmt_execute($stmt)) {
            $res = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        } else {
            error_log("Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
    } else {
        error_log("Prepare failed: " . mysqli_error($con));
        return false;
    }
}

function insert($sql, $values, $datatypes) {
    global $con;
    // Ensure $con is accessible within the function
    if ($stmt = mysqli_prepare($con, $sql)) {
        // Convert $values to references
        $refs = [];
        foreach ($values as $key => $value) {
            $refs[$key] = &$values[$key];
        }
        // Combine $stmt, $datatypes, and $refs for binding
        $params = array_merge([$stmt, $datatypes], $refs);
        call_user_func_array('mysqli_stmt_bind_param', $params);
        if (mysqli_stmt_execute($stmt)) {
            $res = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        } else {
            error_log("Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
    } else {
        error_log("Prepare failed: " . mysqli_error($con));
        return false;
    }
}

function selectAll($table) {
    $con = $GLOBALS['con'];
    $res = mysqli_query($con, "SELECT * FROM $table");
    return $res;
}

function delete($sql, $values, $datatypes) {
    global $con;
    // Ensure $con is accessible within the function
    if ($stmt = mysqli_prepare($con, $sql)) {
        // Convert $values to references
        $refs = [];
        foreach ($values as $key => $value) {
            $refs[$key] = &$values[$key];
        }
        // Combine $stmt, $datatypes, and $refs for binding
        $params = array_merge([$stmt, $datatypes], $refs);
        call_user_func_array('mysqli_stmt_bind_param', $params);
        if (mysqli_stmt_execute($stmt)) {
            $res = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        } else {
            error_log("Execute failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
    } else {
        error_log("Prepare failed: " . mysqli_error($con));
        return false;
    }
}



?>