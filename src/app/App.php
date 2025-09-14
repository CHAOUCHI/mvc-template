<?php
class App{
    public static function start(){
        $date = new DateTime();
        console($date->format('H:i:s'));
    }
}