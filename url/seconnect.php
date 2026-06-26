<?php
session_start();
if(isset($_POST['login']) and isset($_POST['motpass'])){
    if($_POST['login']=='admin' and $_POST['motpass']==12){

        $_SESSION['acces']=true;//DECLARATION DE LA SESSION
        $_SESSION['depuis']=date('H').'H:'.date('i')."min";
        $_SESSION['ip']=$_SERVER['REMOTE_ADDR'];//REC ADRESS IP


        header('Location:index.php');
    }else{
        header('Location:login.php?echec');
    }
}else{
    header('Location:login.php?attent');
}
?>