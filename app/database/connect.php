<?php 
function connect(){
    return new PDO('mysql:host=localhost;dbname=aula_php', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

}