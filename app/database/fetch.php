<?php
function all($table, $fields = '*')
{
    try {
        $connection = connect();
        $query = $connection->query("SELECT {$fields} FROM {$table}");
        return $query->fetchAll();
    } catch (PDOException $e) {
        var_dump($e->getMessage());
    }
}

function findBy($table, $field, $value, $fields = '*')
{
    try {
        $connection = connect();
        $prepere = $connection->prepare("SELECT {$fields} FROM {$table} WHERE {$field} = :{$field}");
        $prepere->execute([$field => $value]);
        
        return $prepere->fetch();
    } catch (PDOException $e) {
        var_dump($e->getMessage());
    }

}