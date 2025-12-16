<?php

namespace Mafioznek\Git7;

interface Notification
{
   public function send(string $message): string;
   public function getStatus(): string;
   public function getType(): string;
}