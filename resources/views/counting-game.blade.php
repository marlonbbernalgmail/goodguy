<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counting Game</title>
    <link rel="stylesheet" href="{{ url('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f3f4f6;
        }
        .objects {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px; /* Increased gap between images */
            margin: 40px 0;
        }
        .object {
            width: 320px; /* 4x larger width */
            height: 320px; /* 4x larger height */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .object img {
            max-width: 100%;
            max-height: 100%;
        }
        .btn-group {
            margin: 40px 0;
        }
        button {
            padding: 15px 30px;
            margin: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            font-size: 18px;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Interactive Counting Game</h1>
    <p>How many objects do you see?</p>

    <div id="objects-container" class="objects"></div>
    <div class="btn-group" id="answers-container"></div>

    <script>
        // Predefined images for objects
        const images = [
            "{{ url('images/apple.png') }}",
            "{{ url('images/banana.png') }}",
            "{{ url('images/orange.png') }}",
            "{{ url('images/pineapple.png') }}",
            "{{ url('images/watermelon.png') }}",
            // "{{ url('images/car.png') }}",
            // "{{ url('images/train.png') }}"
        ];

        // Generate random objects
        const randomCount = Math.floor(Math.random() * 7) + 1;
        const objectsContainer = document.getElementById('objects-container');
        const answersContainer = document.getElementById('answers-container');

        // Display objects with random images
        for (let i = 0; i < randomCount; i++) {
            const objectDiv = document.createElement('div');
            objectDiv.classList.add('object');

            const img = document.createElement('img');
            img.src = images[Math.floor(Math.random() * images.length)];
            objectDiv.appendChild(img);

            objectsContainer.appendChild(objectDiv);
        }

        // Generate answer options
        const answers = [randomCount, randomCount + 1, randomCount - 1].sort(() => 0.5 - Math.random());
        answers.forEach(answer => {
            const button = document.createElement('button');
            button.textContent = answer;
            button.onclick = () => checkAnswer(answer);
            answersContainer.appendChild(button);
        });

        // Check answer
        function checkAnswer(selected) {
            if (selected === randomCount) {
                Swal.fire({
                    icon: 'success',
                    title: 'Correct!',
                    text: `You counted ${randomCount} objects!`,
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Try again!',
                });
            }
        }
    </script>
</body>
</html>
