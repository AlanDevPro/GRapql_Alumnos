<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Alumnos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 200vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            overflow: hidden;
            position: relative;
        }

        /* Efectos de fondo */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(138, 43, 226, 0.1) 0%, transparent 50%);
            animation: rotate 20s linear infinite;
        }

        body::after {
            content: '';
            position: absolute;
            top: 20%;
            right: 10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(75, 0, 130, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.1); }
        }

        .container {
            text-align: center;
            z-index: 10;
            position: relative;
            max-width: 800px;
            padding: 60px 40px;
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 30px;
            line-height: 1.2;
            background: linear-gradient(135deg, #ffffff 0%, #e0e0e0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
        }

        .subtitle {
            font-size: 1.3rem;
            color: #b0b0b0;
            margin-bottom: 60px;
            line-height: 1.6;
            font-weight: 400;
        }

        .tech-icons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin-top: 50px;
        }

        .icon-container {
            position: relative;
            animation: float 3s ease-in-out infinite;
        }

        .icon-container:nth-child(2) {
            animation-delay: 1.5s;
        }

        .laravel-icon {
            width: 120px;
            height: 120px;
            position: relative;
        }

        .laravel-icon img {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 10px 30px rgba(255, 45, 85, 0.4));
            transition: all 0.3s ease;
        }

        .laravel-icon:hover img {
            transform: scale(1.1);
            filter: drop-shadow(0 15px 40px rgba(255, 45, 85, 0.6));
        }

        .graphql-icon {
            width: 120px;
            height: 120px;
            position: relative;
        }

        .graphql-icon img {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 10px 30px rgba(231, 20, 138, 0.4));
            transition: all 0.3s ease;
        }

        .graphql-icon:hover img {
            transform: scale(1.1);
            filter: drop-shadow(0 15px 40px rgba(231, 20, 138, 0.6));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .powered-by {
            font-size: 1.5rem;
            color: white;
            margin-top: 40px;
            font-weight: 600;
            letter-spacing: 1px;
            text-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
        }

        @media (max-width: 768px) {
            .container {
                padding: 40px 20px;
            }
            
            h1 {
                font-size: 2.5rem;
            }
            
            .subtitle {
                font-size: 1.1rem;
            }
            
            .tech-icons {
                gap: 30px;
            }
            
            .laravel-icon,
            .graphql-icon {
                width: 90px;
                height: 90px;
            }
            
            .powered-by {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 2rem;
            }
            
            .tech-icons {
                flex-direction: column;
                gap: 30px;
            }
            
            .powered-by {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistema de Gestión<br>de Alumnos</h1>
        
        <p class="subtitle">
            Plataforma moderna para la administración académica integral
        </p>
        
        <div class="tech-icons">
            <div class="icon-container">
                <div class="laravel-icon">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Laravel.svg/1200px-Laravel.svg.png" alt="Laravel Logo">
                </div>
            </div>
            
            <div class="icon-container">
                <div class="graphql-icon">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/17/GraphQL_Logo.svg/1200px-GraphQL_Logo.svg.png" alt="GraphQL Logo">
                </div>
            </div>
        </div>
        
        <p class="powered-by">
             LARAVEL + GRAPHQL
        </p>
    </div>
</body>
</html>