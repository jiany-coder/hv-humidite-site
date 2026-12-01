<?php
$d=__DIR__;$f=$d.'/HV-humidite-v2.zip';$z=new ZipArchive;
if($z->open($f)===true){$z->extractTo($d);$z->close();echo 'OK';@unlink(__FILE__);}else{echo 'ERR';}
