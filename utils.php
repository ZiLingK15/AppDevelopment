<?php // core/utils.php
require_once __DIR__.'/../config/db.php';
function audit($pdo,$user_id,$action,$details=''){
  $st=$pdo->prepare("INSERT INTO audit_log(user_id,action,details) VALUES(?,?,?)");
  $st->execute([$user_id,$action,$details]);
}
function flash($key,$val=null){ if($val===null){$v=$_SESSION[$key]??null; unset($_SESSION[$key]); return $v;} $_SESSION[$key]=$val; }
function show_flash_message() {
    if ($msg = flash('flash_message')) {
        echo "<div class='flash-message'>{$msg}</div>";
    }
}
function asset($path){
  static $base=null;
  if($base===null){
    $doc_root=str_replace('\\','/',$_SERVER['DOCUMENT_ROOT']??'');
    $project_root=dirname(__DIR__);
    $project_root=str_replace('\\','/',$project_root);
    if(strpos($project_root,$doc_root)===0){
      $base=str_replace($doc_root,'',$project_root);
      $base=rtrim($base,'/');
    }else{
      $script_name=$_SERVER['SCRIPT_NAME']??'';
      $script_name=str_replace('\\','/',$script_name);
      $parts=explode('/',$script_name);
      if(count($parts)>1 && $parts[1]!==''){
        $base='/'.$parts[1];
      }else{
        $base='';
      }
    }
  }
  $path=str_replace('\\','/',$path);
  $path=ltrim($path,'/');
  if($base==='') return '/'.$path;
  return rtrim($base,'/').'/'.$path;
}
