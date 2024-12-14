<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.css" rel="stylesheet" />
      <style>
      /* Optional: Add a sticky note effect */
      .sticky-note {
        position: fixed;
        top: 10%;
        right: 10%;
        background-color: #fdfd96; /* Sticky note background */
        padding: 1rem;
        width: 250px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
        font-size: 0.1rem; /* Smaller font size */
        line-height: 1.2;  /* Line height for readability */
      }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
  </head>
  <body>
    @inertia
  </body>
</html>