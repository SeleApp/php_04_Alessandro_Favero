<?php

$users = [
	['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
	['name' => 'Luca', 'surname' => 'Rossi', 'gender' => 'M'],
	['name' => 'Giulia', 'surname' => 'Bianchi', 'gender' => 'F'],
	['name' => 'Marco', 'surname' => 'Verdi', 'gender' => 'M'],
	['name' => 'Sara', 'surname' => 'Neri', 'gender' => 'F'],
	['name' => 'Alex', 'surname' => 'Gallo', 'gender' => 'NB'],
	['name' => 'Elena', 'surname' => 'Romano', 'gender' => 'F'],
	['name' => 'Matteo', 'surname' => 'Conti', 'gender' => 'M'],
	['name' => 'Francesca', 'surname' => 'Greco', 'gender' => 'F'],
	['name' => 'Noa', 'surname' => 'Esposito', 'gender' => 'NB'],
];

foreach ($users as $user) {
	$fullName = $user['name'] . ' ' . $user['surname'];

	switch (strtoupper($user['gender'])) {
		case 'M':
			$greeting = 'Buongiorno Sig. ' . $fullName;
			break;
		case 'F':
			$greeting = 'Buongiorno Sig.ra ' . $fullName;
			break;
		default:
			$greeting = 'Buongiorno ' . $fullName;
			break;
	}

	echo $greeting . '<br>';
}

?>
