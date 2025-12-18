<footer class="footer">
    <p>CRUD VISTANTES - Registro de nuevos visitantes y su Listado </p>
    <p>
        <a href="https://InfoVisitantes.com">www.infovisitantes.com</a> &copy; 
        <script>
            document.write(new Date().getFullYear());
        </script>
        Todos los Derechos Reservados.
    </p>
</footer>

<style>
    /* Asegura que el body ocupe toda la pantalla */
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }

    /* Contenedor principal para empujar el footer abajo */
    .content {
        flex: 1;
    }

    /* Estilos del footer */
    .footer {
        background-color: #200b51ff;
        color: white;
        text-align: center;
        padding: 15px 0;
        font-family: Arial, sans-serif;
        font-size: 14px;
        position: relative;
        bottom: 0;
        width: 100%;
    }

    .footer a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    .footer a:hover {
        text-decoration: underline;
    }
</style>