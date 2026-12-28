<?php

chdir(dirname(__FILE__) . '/../');

include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");

set_time_limit(0);

include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");

$ctl = new control_modules();

include_once(DIR_MODULES . 'webvars/webvars.class.php');

$webvars = new webvars();

$checked_time = 0;

echo date("H:i:s") . ' ' . sprintf($webvars->t('WEBVARS_LOG_RUNNING', 'running %s'), basename(__FILE__)) . PHP_EOL;

while (1)
{
   if (time() - $checked_time > 10)
   {
      $checked_time = time();
      setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);

      // check all web vars
      $webvars->checkAllVars();
   }

   if (file_exists('./reboot') || IsSet($_GET['onetime']))
   {
      exit;
   }

   sleep(1);
}

DebMes(sprintf($webvars->t('WEBVARS_LOG_UNEXPECTED_CLOSE', 'Unexpected close of cycle: %s'), basename(__FILE__)));