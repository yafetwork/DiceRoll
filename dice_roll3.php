<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dice Roll Game</title>
</head>
<body style="background-color: lightgreen;">
	<h1>Let's Roll Some Dice!</h1>

	<?php  
		// Global Variables
		$faceNamesSingular = array("one", "two", "three", "four", "five", "six");
		$faceNamesPlural = array("ones", "twos", "threes", "fours", "fives", "sixes");

		// Definition of the checkForDoubles() function
		function checkForDoubles($die1, $die2) {
			global $faceNamesSingular;
			global $faceNamesPlural;

			if ($die1 === $die2) {
				// We're here because we have doubles!
				echo "<p>The roll was double ", $faceNamesPlural[$die1-1], "</p>";
				return true;
			} else {
				// We don't have doubles if we're here
				echo "<p>The roll was a ", $faceNamesSingular[$die1-1], " and a ", $faceNamesSingular[$die2-1], "</p>";
				return false;
			}
		} // end of function

		// Definition of the displayScoreText() function
		function displayScoreText($score) {

			switch($score) {
				case 2:
					echo "<p>You rolled snake eyes!</p>";
					break;
				case 3:
					echo "<p>You rolled a loose deuce!</p>";
					break;
				case 5:
					echo "<p>You rolled a fever five!</p>";
					break;
				case 7:
					echo "<p>You rolled a natural!</p>";
					break;
				case 9:
					echo "<p>You rolled a nina!</p>";
					break;
				case 11:
					echo "<p>You rolled a yo!</p>";
					break;
				case 12:
					echo "<p>You rolled boxcars!</p>";
					break;
			}
		} // end of function

		// We're back to global code again
		$dice = array();
		$doublesCount = 0;
		$rollCount = 1;

		while($rollCount <= 4) {
			$dice[0] = rand(1, 6);
			$dice[1] = rand(1, 6);
			$total = $dice[0] + $dice[1];
			echo "<h3>The total score for roll number $rollCount was: $total</h3>";
			$doubles = checkForDoubles($dice[0], $dice[1]);
			displayScoreText($total);
			if($doubles === true) {
				++$doublesCount;
			}
			++$rollCount;
			echo "<hr/>";

		} // end of loop

		echo "<p><strong>Doubles occured on $doublesCount of your rolls.</strong></p>";
	?>
</body>
</html>