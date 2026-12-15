<?php

    class Producto Extends Controller {

        function __construct() {

            parent ::__construct(); 
            
            
        }

        function render() {

            $this->view->render('producto/index');
        }

        /*
            Método:  delelte
            Descripción: Elimina un producto
            Parámetros:  $id: Identificador del producto a eliminar
        */
        function delete($param = []) {

            $id = $param[0];

            echo "Eliminar producto con id: " . $id;

            exit();
        }

        /*
            Método:  show
            Descripción: Muestra los detalles de un producto
            Parámetros:  $id: Identificador del producto a mostrar
        */
        function show($param = []) {

            $id = $param[0];

            echo "Muestra producto con id: " . $id;

            exit();
        }

        /*
            Método:  edit
            Descripción: Muestra los detalles de un producto
            Parámetros:  $id: Identificador del producto a mostrar
        */
        function edit($param = []) {

            $id = $param[0];

            echo "Edita producto con id: " . $id;

            exit();
        }

        function update ($param = []) {

            $id = $param[0];

            echo "Actualiza producto con id: " . $id;

            exit();
        }
    }

?>