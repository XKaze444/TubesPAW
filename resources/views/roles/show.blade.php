
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: #121212;
        }

        .animation-container {
            position: relative;
            width: 250px;
            height: 350px;
            display: flex;
            justify-content: center;
            align-items: flex-end;
        }

        /* Animasi melompat */
        .jump {
            position: absolute;
            bottom: 0;
            animation: jump 1.2s ease-in-out infinite;
        }

        /* Animasi berputar */
        .spin {
            width: 180px;
            height: 180px;
            object-fit: contain;
            animation: spin 1.5s linear infinite;
        }

        @keyframes jump {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-180px);
            }
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Responsif */
        @media (max-width: 600px) {
            .spin {
                width: 140px;
                height: 140px;
            }
        }
    </style>
</head>

<body>

    <div class="animation-container">
        <div class="jump">
            <img
                src="{{ asset('images/nadip.jpg') }}"
                alt="Animated Image"
                class="spin"
            >
        </div>
    </div>

</body>
</html>
