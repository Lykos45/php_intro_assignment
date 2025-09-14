<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="description" content="This page includes content assisted by AI tools.">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Intro Assignment</title>
</head>
<body>
  <header>
    <h1>Welcome to My PHP Homepage</h1>
  </header>

  <main>
    <section>
      <h2>About Me</h2>
      <p>
        Hello, my name is <strong>Carlos</strong>. I enjoy comic books, movies, video games, 
        and fitness. My favorite comics are from both Marvel and DC.
      </p>
    </section>

    <section>
      <h2>Favorite Quote</h2>
      <?php
        // Store favorite quote in a PHP variable
        $quote = "With great power comes great responsibility. - Spider-Man";
        echo "<p>My favorite quote is: <em>$quote</em></p>";
      ?>
    </section>

    <section>
      <h2>Company Address</h2>
      <?php
        // Define variables for the company address
        $company = "CodeStream Solutions";
        $address = "3939 Valley View Ln";
        $city = "Farmers Branch";
        $state = "TX";
        $zip = "75244";

        // Concatenate the address into a formatted block
        echo "<address>";
        echo "<strong>$company</strong><br>";
        echo "$address<br>";
        echo "$city, $state $zip";
        echo "</address>";
      ?>
    </section>

    <section>
      <h2>Math Operations</h2>
      <?php
        // Define two numbers
        $x = 20;
        $y = 6;

        // Perform arithmetic operations and display results
        echo "<p>Addition ($x + $y): " . ($x + $y) . "</p>";
        echo "<p>Subtraction ($x - $y): " . ($x - $y) . "</p>";
        echo "<p>Multiplication ($x * $y): " . ($x * $y) . "</p>";
        echo "<p>Division ($x / $y): " . ($x / $y) . "</p>";
        echo "<p>Modulus ($x % $y): " . ($x % $y) . "</p>";
      ?>
    </section>

    <section>
      <h2>Constant and Script Info</h2>
      <?php
        // Define a constant with my name
        define("MY_NAME", "Carlos");

        // Display constant
        echo "<p>My name constant is: " . MY_NAME . "</p>";

        // Use PHP superglobal to display the current script filename
        echo "<p>Current script filename: " . $_SERVER['PHP_SELF'] . "</p>";
      ?>
    </section>
  </main>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> PHP Intro Assignment</p>
  </footer>
</body>
</html>
