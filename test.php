<?php

require_once(__DIR__ . '\vendor\autoload.php');

use Mafioznek\Git7\EmailNotification;
use Mafioznek\Git7\SMSNotification;


$a = new EmailNotification();
echo $a->send("Привет,мир!");
echo "\nТип: " . $a->getType();
echo "\nСтатус:" . $a->getStatus();
echo "\n";

$sms = new SMSNotification();
echo $sms->send("Привет!");
echo "\nТип: " . $sms->getType();
echo "\nСтатус: " . $sms->getStatus();