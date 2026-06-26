<?php
session_start();
include_once "connexion.php";
if(isset($_POST['login']) and isset($_POST['motpass'])){
    $sel_agent= $con->prepare('SELECT * FROM agent WHERE matriculeagent=? and secretagent=?');
    $sel_agent->execute(array($_POST['login'], $_POST['motpass']));
    if($data=$sel_agent->fetch()){
        $_SESSION['acces']=true;
        $_SESSION['heurcon']= date('H:i:s');
        $_SESSION['ip']=$_SERVER['REMOTE_ADDR'];//REC ADRESS IP
        $_SESSION['user'] = $data['nomagent'] . "[" . $data['matriculeagent'] . "]";
        header('location:index2.php');

    }else{
        header('Location:login.php?echec');
    }

}else{
    header('location:login.php?attent');
}
?>