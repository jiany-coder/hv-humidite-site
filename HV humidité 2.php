<?php
$z=new ZipArchive; $d=__DIR__;
if($z->open($d.'/HV humidité 1.zip')===true){$z->extractTo($d);$z->close();@unlink($d.'/HV humidité 1.zip');echo 'OK';@unlink(__FILE__);}else{echo 'ERR';}
