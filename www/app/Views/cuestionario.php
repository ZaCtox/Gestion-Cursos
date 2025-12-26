<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionario de Cuidado de Jardines</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f9;
        }

        .container {
            max-width: 600px;
            width: 100%;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .question {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .question h3 {
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .options label {
            display: block;
            margin-bottom: 5px;
        }

        button {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .alert-box {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }

        .alert-box h3 {
            color: #333;
        }

        .alert-box button {
            margin: 10px 5px;
            background-color: #28a745;
        }

        .alert-box button.exit {
            background-color: #dc3545;
        }

        .alert-box .buttons {
            display: flex;
            justify-content: space-between;
        }

        .alert-box button:hover {
            opacity: 0.9;
        }

        .development-question {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .development-question textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cuestionario de Cuidado de Jardines</h1>
        <form id="quizForm">
            <div class="question">
                <h3>1. ¿Cuál es la frecuencia ideal para regar la mayoría de las plantas en un jardín?</h3>
                <div class="options">
                    <label><input type="radio" name="q1" value="a"> Todos los días sin excepción</label>
                    <label><input type="radio" name="q1" value="b"> Dos o tres veces por semana, dependiendo del clima</label>
                    <label><input type="radio" name="q1" value="c"> Una vez al mes</label>
                    <label><input type="radio" name="q1" value="d"> Cada vez que las hojas se vean secas</label>
                </div>
            </div>
            <div class="question">
                <h3>2. ¿Qué se recomienda hacer antes de plantar en el jardín?</h3>
                <div class="options">
                    <label><input type="radio" name="q2" value="a"> Añadir grava para decorar</label>
                    <label><input type="radio" name="q2" value="b"> Limpiar el área de maleza y mejorar el suelo con compost</label>
                    <label><input type="radio" name="q2" value="c"> Podar las plantas cercanas</label>
                    <label><input type="radio" name="q2" value="d"> Cubrir el área con césped artificial</label>
                </div>
            </div>
            <div class="development-question">
                <h3>Pregunta de desarrollo</h3>
                <textarea name="development" rows="4" placeholder="Describe una experiencia cuidando un jardín o qué medidas tomarías para mejorarlo."></textarea>
            </div>
            <button type="button" onclick="submitQuiz()">Enviar</button>
        </form>
    </div>
    <div id="alertBox" class="alert-box" style="display: none;">
        <h3 id="alertMessage"></h3>
        <div class="buttons">
            <button onclick="window.location.href='inicio.html'">Volver al inicio</button>
            <button class="exit" onclick="window.close()">Salir</button>
        </div>
    </div>
    <script>
        function submitQuiz() {
            const answers = {
                q1: 'b',
                q2: 'b'
            };
            let totalQuestions = Object.keys(answers).length;
            let incorrectAnswers = [];
            for (const question in answers) {
                const selectedOption = document.querySelector(`input[name="${question}"]:checked`);
                if (!selectedOption || selectedOption.value !== answers[question]) {
                    incorrectAnswers.push(`Pregunta ${question.slice(1)}: La respuesta correcta es "${answers[question].toUpperCase()}".`);
                }
            }
            let alertMessage = "";
            if (incorrectAnswers.length > 0) {
                alertMessage = "Respuestas incorrectas:\n" + incorrectAnswers.join("\n");
            } else {
                alertMessage = "¡Felicidades! Respondiste todo correctamente.";
            }
            document.getElementById('alertMessage').textContent = alertMessage;
            document.getElementById('alertBox').style.display = 'block';
        }
    </script>
</body>
</html>
