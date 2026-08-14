<?php

$hosts_aceptados = array('localhost', '127.0.0.1', '192.168.165.13');
$metodo_aceptado = "POST";
$usuario_correcto = base64_encode(hash("sha1", "Admin"));
$password_correcto = base64_encode(hash("sha1", "Admin"));
$txt_usuario = ((isset($_POST["txt_usuario"])) ? $_POST["txt_usuario"] : null);
$txt_password = ((isset($_POST["txt_password"])) ? $_POST["txt_password"] : null);
$token = "";

if (in_array($_SERVER["HTTP_HOST"], $hosts_aceptados)) {
    //LA DIRECCION IP ESTA DENTRO DE LAS AUTORIZADAS
    if ($_SERVER["REQUEST_METHOD"] == $metodo_aceptado) {
        //EL METODO ENVIADO DESDE EL FORMULARIO ES CORRECTO (GET/POST)
        if (isset($txt_usuario) && !empty($txt_usuario)) {
            //EL CAMPO DE USUARIO NO VIENE VACIO
            if (isset($txt_password) && !empty($txt_password)) {
                //EL CAMPO DE CONTRASEÑA NO VIENE VACIO
                if ($txt_usuario == $usuario_correcto) {
                    //EL CAMPO DE USUARIO NO VIENE VACIO
                    if ($txt_password == $password_correcto) {
                        //EL VALOR DE LA CONTRASEÑA QUE VIENE DEL FORMULARIO ES EL CORRECTO
                        $ruta = "welcome.php";
                        $msg = "";
                        $codigo_estado = 200;
                        $texto_estado = "OK";
                        list($usec, $sec) = explode(' ', microtime());
                        $token = base64_encode(date("Y-m-d H:i:s", $sec) . substr($sec, 1));
                    } else {
                        //NO COINCIDEN LOS VALORES DE LA CONTRASEÑA CON EL CORRECTO
                        //EL VALOR DE LA CONTRASEÑA QUE VIENE DEL FORMULARIO NO ES EL AUTORIZADO
                        $ruta = "";
                        $msg = "La contraseña no es correcta";
                        $codigo_estado = 401;
                        $texto_estado = "Unauthorized";
                        $token = "";
                    }
                } else {
                    //NO COINCIDEN LOS VALORES DEL USUARIO CON EL CORRECTO
                    //EL VALOR DEL CAMPO DE USUARIO QUE VIENE DEL FORMULARIO NO ES EL AUTORIZADO
                    $ruta = "";
                    $msg = "El usuario no es el correcto";
                    $codigo_estado = 401;
                    $texto_estado = "Unauthorized";
                    $token = "";
                }
            } else {
                //EL CAMPO DE LA CONTRASEÑA ESTA VACIO O NO EXISTE EN MEMORIA
                $ruta = "";
                $msg = "El campo de la contraseña no debe quedar vacío";
                $codigo_estado = 412;
                $texto_estado = "Precondition failed";
                $token = "";
            }
        } else {
            //EL CAMPO DE LA USUARIO ESTA VACIO O NO EXISTE EN MEMORIA
            $ruta = "";
            $msg = "El campo de usuario no debe quedar vacío";
            $codigo_estado = 412;
            $texto_estado = "Precondition failed";
            $token = "";
        }
    } else {
        //EL FORMULARIO ENVIO UNA PETICION DE TIPO DIFERENTE A GET O POST (EL AUTORIZADO ES POST)
        $ruta = "";
        $msg = "El metodo HTTP no es permitido";
        $codigo_estado = 405;
        $texto_estado = "Method not allowed";
        $token = "";
    }
} else {
    //LA DIRECCION IP NO ESTA AUTORIZADA
    $ruta = "";
    $msg = "La dirección IP no esta permitida";
    $codigo_estado = 403;
    $texto_estado = "Forbidden";
    $token = "";
}

$arreglo_respuesta = array(
    "status" => ((intval($codigo_estado) == 200) ? "success" : "error"),
    "error" => ((intval($codigo_estado) == 200) ? "" : array("code" => $codigo_estado, "message" => $msg)),
    "data" => array(
        "url" => $ruta,
        "token" => $token
    ),
    "count" => 1
);

header("HTTP/1.1 " . $codigo_estado . " " . $texto_estado);
header("Content-Type: application/json");
echo (json_encode($arreglo_respuesta));
