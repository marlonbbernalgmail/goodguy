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
            gap: 40px;
            margin: 40px 0;
        }
        .object {
            width: 320px;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .object img {
            max-width: 100%;
            max-height: 100%;
        }

        #answers-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px; /* Space between answer images */
            width: 100%; /* Make the container span the full width of the screen */
            padding: 10px 0; /* Optional: Add vertical padding */
            background-color: rgba(255, 255, 255, 0.9); /* Optional: Add a semi-transparent background */
            position: fixed; /* Keep it fixed at the bottom of the page */

        }

        .btn-group {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 10px 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-group img {
            width: 180px;
            height: 180px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-group img:hover {
            animation: bounce 0.5s ease;
        }
        .characters {
            display: none; /* Hidden by default */
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
        }
        .character {
            width: 28vw;
            height: auto;
        }
        .dance {
            animation: dance 1s infinite;
        }
        @keyframes bounce {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.3);
            }
        }
        @keyframes dance {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2) rotate(5deg);
            }
        }
    </style>
</head>
<body>
    <h1>Interactive Counting Game</h1>
    <p>How many objects do you see?</p>

    <div id="objects-container" class="objects"></div>
    <div id="dancing-characters" class="characters"></div>
    <div id="answers-container" class="btn-group"></div>

    <script>
        // Predefined images for objects
        const images = [
            "{{ url('images/apple.png') }}",
            "{{ url('images/banana.png') }}",
            "{{ url('images/orange.png') }}",
            "{{ url('images/pineapple.png') }}",
            "{{ url('images/watermelon.png') }}"
        ];

        // Generate random objects
        const randomImage = images[Math.floor(Math.random() * images.length)];
        const randomCount = Math.floor(Math.random() * 5) + 1;
        const objectsContainer = document.getElementById('objects-container');
        const answersContainer = document.getElementById('answers-container');

        // Display objects with the same random image
        for (let i = 0; i < randomCount; i++) {
            const objectDiv = document.createElement('div');
            objectDiv.classList.add('object');

            const img = document.createElement('img');
            img.src = randomImage;
            objectDiv.appendChild(img);

            objectsContainer.appendChild(objectDiv);
        }

        // Generate 7 answer options, including the correct answer
        const answers = new Set();
        answers.add(randomCount); // Ensure the correct answer is included

        while (answers.size < 7) {
            const randomOption = Math.floor(Math.random() * 7) + 1; // Generate random numbers between 1 and 7
            answers.add(randomOption);
        }

        // Convert the Set to an Array and shuffle
        const answerArray = Array.from(answers).sort(() => 0.5 - Math.random());

        // Display the answer options
        answerArray.forEach(answer => {
            const img = document.createElement('img');
            img.src = `{{ url('images/numbers') }}/${answer}.png`; // Use number images
            img.alt = `Number ${answer}`;
            img.style.width = '200px'; // Make the image big
            img.style.height = '200px';
            img.style.cursor = 'pointer'; // Make it clear that it's clickable
            img.onclick = () => checkAnswer(answer); // Handle the click event
            answersContainer.appendChild(img);
        });



        // Array of dancing character images
        const characters = [
            "{{ url('images/characters/dance1.gif') }}",
            "{{ url('images/characters/dance2.gif') }}",
            "{{ url('images/characters/dance3.gif') }}",
            "{{ url('images/characters/dance4.gif') }}",
            "{{ url('images/characters/dance5.gif') }}",
            "{{ url('images/characters/dance6.gif') }}",
            "{{ url('images/characters/dance7.gif') }}",
            "{{ url('images/characters/dance8.gif') }}",
            "{{ url('images/characters/dance9.gif') }}"          
        ];

        const charactersContainer = document.getElementById('dancing-characters');
     

        // Preload correct sounds
        const correctSounds = Array.from({ length: 9 }, (_, i) =>
            new Audio(`{{ url('audio/correct${i + 1}.mp3') }}`)
        );
        const wrongSound = new Audio(`{{ url('audio/wrong.mp3') }}`);

        // Check answer
        function checkAnswer(selected) {
            const objectImages = document.querySelectorAll('.object img');

            // Stop all sounds to prevent overlap
            correctSounds.forEach(sound => sound.pause());
            wrongSound.pause();

            if (selected === randomCount) {
                // Hide the answer container
                answersContainer.style.display = 'none';

                // Randomly select and play a correct sound
                const randomSound = correctSounds[Math.floor(Math.random() * correctSounds.length)];
                randomSound.play();

                // Add GIFs to the characters container
                // Function to get a random subset of GIFs
                function getRandomizedGifs(gifs, count) {
                    const shuffled = gifs.sort(() => 0.5 - Math.random()); // Shuffle the array
                    return shuffled.slice(0, count); // Return the first 'count' items
                }

                // Add randomized GIFs to the "dancing-characters" container
                charactersContainer.innerHTML = ''; // Clear any existing characters
                const randomizedGifs = getRandomizedGifs(characters, 3); // Get 3 random GIFs (or adjust the number as needed)
                randomizedGifs.forEach(characterSrc => {
                    const img = document.createElement('img');
                    img.src = characterSrc;
                    img.classList.add('character');
                    charactersContainer.appendChild(img);
                });

                // Show the characters and add "dance" effect
                charactersContainer.style.display = 'flex';
                objectImages.forEach(img => img.classList.add('dance'));

                // Stop animation and reload the page after the sound ends
                randomSound.onended = () => {
                    objectImages.forEach(img => img.classList.remove('dance'));
                    charactersContainer.style.display = 'none';
                    location.reload();
                };
            } else {
                // Play the wrong sound
                wrongSound.play();
            }
        }
    </script>
</body>
</html>
