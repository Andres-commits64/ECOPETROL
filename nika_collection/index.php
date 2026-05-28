<?php
session_start();

/*
ROLES:
1 = Administrador
2 = Usuario con cuenta
3 = Invitado (sin cuenta)
*/
if (!isset($_SESSION['rol'])) {
    $_SESSION['rol'] = 3;
}

$rol = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIKA COLLECTION</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f4f4;
        }

        header{
            background:linear-gradient(90deg,#000,#6a00ff);
            padding:20px 50px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            color:white;
        }

        header h1{
            font-size:35px;
            letter-spacing:2px;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin-left:20px;
            font-weight:bold;
            transition:0.3s;
        }

        nav a:hover{
            color:#ffd700;
        }

        .hero{
            height:90vh;
            background:url('https://images.unsplash.com/photo-1521572267360-ee0c2909d518?q=80&w=1600&auto=format&fit=crop') center/cover;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            position:relative;
            color:white;
        }

        .hero::before{
            content:'';
            position:absolute;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
        }

        .hero-content{
            position:relative;
            z-index:10;
        }

        .hero h2{
            font-size:60px;
            margin-bottom:20px;
        }

        .hero p{
            font-size:22px;
            margin-bottom:25px;
        }

        .btn{
            background:#6a00ff;
            color:white;
            padding:15px 30px;
            border:none;
            border-radius:30px;
            cursor:pointer;
            font-size:16px;
            transition:0.3s;
        }

        .btn:hover{
            background:#4b00b3;
            transform:scale(1.05);
        }

        .roles{
            padding:60px 40px;
            background:white;
            text-align:center;
        }

        .roles h2{
            font-size:40px;
            margin-bottom:40px;
            color:#6a00ff;
        }

        .contenedor-roles{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
        }

        .card-role{
            background:#f7f7f7;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card-role:hover{
            transform:translateY(-10px);
        }

        .card-role h3{
            margin-bottom:15px;
            color:#6a00ff;
        }

        .catalogo{
            padding:60px 40px;
        }

        .catalogo h2{
            text-align:center;
            font-size:40px;
            margin-bottom:40px;
            color:#6a00ff;
        }

        .productos{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
        }

        .producto{
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .producto:hover{
            transform:scale(1.03);
        }

        .producto img{
            width:100%;
            height:320px;
            object-fit:cover;
        }

        .info{
            padding:20px;
            text-align:center;
        }

        .info h3{
            margin-bottom:10px;
        }

        .precio{
            color:#6a00ff;
            font-size:22px;
            font-weight:bold;
            margin-bottom:15px;
        }

        .mensaje{
            width:90%;
            margin:20px auto;
            padding:15px;
            border-radius:10px;
            text-align:center;
            font-weight:bold;
        }

        .admin{
            background:#d4edda;
            color:#155724;
        }

        .usuario{
            background:#cce5ff;
            color:#004085;
        }

        .invitado{
            background:#fff3cd;
            color:#856404;
        }

        footer{
            background:black;
            color:white;
            text-align:center;
            padding:25px;
            margin-top:50px;
        }

        @media(max-width:768px){

            header{
                flex-direction:column;
                text-align:center;
            }

            nav{
                margin-top:15px;
            }

            .hero h2{
                font-size:40px;
            }

        }

    </style>
    ///---------------------------------------//
</head>
<body>

<header>

    <h1>NIKA COLLECTION</h1>

    <nav>
        <a href="#">Inicio</a>
        <a href="#catalogo">Catálogo</a>
        <a href="#roles">Roles</a>
        <a href="login.php">Login</a>
    </nav>

</header>

<section class="hero">

    <div class="hero-content">

        <h2>Moda Exclusiva</h2>

        <p>
            Camisas para hombre y bodys para mujer
        </p>

        <button class="btn">
            Ver Catálogo
        </button>

    </div>

</section>

<?php if($rol == 1){ ?>

    <div class="mensaje admin">
        👑 Sesión iniciada como ADMINISTRADOR
    </div>

<?php } elseif($rol == 2){ ?>

    <div class="mensaje usuario">
        🛒 Sesión iniciada como USUARIO
    </div>

<?php } else { ?>

    <div class="mensaje invitado">
        👀 Estás navegando como INVITADO. Puedes ver productos pero no comprar.
    </div>

<?php } ?>

<section class="roles" id="roles">

    <h2>Tipos de Usuarios</h2>

    <div class="contenedor-roles">

        <div class="card-role">
            <h3>👑 Administrador</h3>

            <p>
                Puede administrar productos,
                editar catálogo,
                gestionar usuarios
                y controlar ventas.
            </p>
        </div>

        <div class="card-role">
            <h3>🛒 Usuario con Cuenta</h3>

            <p>
                Puede comprar productos,
                iniciar sesión,
                agregar al carrito
                y realizar pedidos.
            </p>
        </div>

        <div class="card-role">
            <h3>👀 Usuario Invitado</h3>

            <p>
                Solo puede visualizar
                el catálogo de productos
                sin realizar compras.
            </p>
        </div>

    </div>

</section>

<section class="catalogo" id="catalogo">

    <h2>Catálogo</h2>

    <div class="productos">

        <div class="producto">

            <img src="https://images.unsplash.com/photo-1603252109303-2751441dd157?q=80&w=1200&auto=format&fit=crop">

            <div class="info">

                <h3>Camisa Premium Hombre</h3>

                <p class="precio">$120.000</p>

                <?php if($rol == 3){ ?>

                    <button class="btn" onclick="alert('Debes iniciar sesión para comprar')">
                        Ver Producto
                    </button>

                <?php } else { ?>

                    <button class="btn">
                        Comprar
                    </button>

                <?php } ?>

            </div>

        </div>

        <div class="producto">

            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=1200&auto=format&fit=crop">

            <div class="info">

                <h3>Body Elegante Mujer</h3>

                <p class="precio">$95.000</p>

                <?php if($rol == 3){ ?>

                    <button class="btn" onclick="alert('Debes iniciar sesión para comprar')">
                        Ver Producto
                    </button>

                <?php } else { ?>

                    <button class="btn">
                        Comprar
                    </button>

                <?php } ?>

            </div>

        </div>

        <div class="producto">

            <img src="https://images.unsplash.com/photo-1523398002811-999ca8dec234?q=80&w=1200&auto=format&fit=crop">

            <div class="info">

                <h3>Camisa Casual Hombre</h3>

                <p class="precio">$99.000</p>

                <?php if($rol == 3){ ?>

                    <button class="btn" onclick="alert('Debes iniciar sesión para comprar')">
                        Ver Producto
                    </button>

                <?php } else { ?>

                    <button class="btn">
                        Comprar
                    </button>

                <?php } ?>

            </div>

        </div>

        <div class="producto">

            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=1200&auto=format&fit=crop">

            <div class="info">

                <h3>Body Fashion Mujer</h3>

                <p class="precio">$110.000</p>

                <?php if($rol == 3){ ?>

                    <button class="btn" onclick="alert('Debes iniciar sesión para comprar')">
                        Ver Producto
                    </button>

                <?php } else { ?>

                    <button class="btn">
                        Comprar
                    </button>

                <?php } ?>

            </div>

        </div>

    </div>

</section>

<footer>

    <p>
        © 2026 NIKA COLLECTION | Moda y Estilo
    </p>

</footer>

</body>
</html>


