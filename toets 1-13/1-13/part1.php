<?php
/*
	PHP-TOETS — BESTANDEN 01 T.E.M. 13

	Tijd: 2 lesuren (richttijd: deel 1 = 45 min., deel 2 = 55 min.)

	DEEL 1 — ZONDER INTERNET OF EIGEN DOCUMENTATIE                  			/40
	Werk in dit bestand. Gebruik echo om resultaten te tonen waar gevraagd.
	Schrijf je code telkens onder de vraag. Bestaande code mag je aanvullen.

	DEEL 2 — MET INTERNET EN EIGEN DOCUMENTATIE                    				/30
	Je mag dit deel thuis afwerken als je niet klaar raakt, maar het
	thuis afgewerkte deel telt slechts gedeeltelijk mee (afspraak leerkracht).

	TOTAAL                                                               		/70
*/


//=1===================================================================
// Maak die variabelen met onderstaande waarden en toon telkens de
// waarde en het datatype in de browser
// - een kommagetal: 7,5
// - een tekst "PHP"
// - een 'true' value
// Maak daarna een variabele met de waarden "rood" en "blauw". 
// Toon ook deze data in de browser op een gepaste manier.
//=================================================================/5=
$kommagetal = 7.5;
echo 'het is een float: ' . $kommagetal;

$tekst = 'php';
echo ', het is een string: ' . $tekst;

$boolean = true;
echo ', het is een boolean: ' . $boolean;

$kleuren = ['rood', 'blauw'];
echo ', Dit zijn de kleuren: ' . $kleuren[1] . ' , ' . $kleuren[0] . '<br>';


// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';



//=2===================================================================
// Bereken en toon:
// - de totale prijs
// - de prijs na een korting van 5 euro
// - de rest bij het delen van de totale prijs door 4
//=================================================================/4=
$prijs = 19;
$aantal = 3;
 
$totalePrijs = $prijs * $aantal;
$korting = 5;

$metKorting = $totalePrijs - $korting;
$rest = $totalePrijs % 4;


echo 'Dit is de totale prijs: ' . $totalePrijs . '<br>';
echo 'Dit is de totale prijs met korting : ' . $metKorting . '<br>';
echo 'Dit is de rest van de totale prijs gedeeld door 4: ' . $rest . '<br>';

// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';


//=3===================================================================
// Toon "Toegang toegestaan" als de bezoeker MINSTENS 16 jaar is
// EN een ticket heeft. Toon anders "Toegang geweigerd".
// Toon daarna "Gratis toegang" wanneer de leeftijd kleiner dan 12
// OF groter dan of gelijk aan 65 is. Toon anders "Betalen".
//=================================================================/5=
$leeftijd = 65;
$heeftTicket = true;

if ($leeftijd >= 16 && $heeftTicket == true) {

	echo 'Toegang is toegestaan.';
}

else {
	echo 'Toegang is geweigerd.';
}
// --------------------------------------
echo '<br>';

if ($leeftijd < 12 || $leeftijd >= 65) {
	echo 'Toegang is gratis. ';
}

else {
	echo 'Je moet betalen.';
}

// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';

//=4===================================================================
// Gebruik de variabele en toon:
// - de waarde afgerond naar boven 
// - de waarde afgerond naar beneden
// - de waarde afgerond tot een geheel getal.
//=================================================================/3=
$getal = -8.7;

echo '<br>';
echo ceil($getal) . '<br>';
echo round($getal) . '<br>';
echo floor($getal) . '<br>';

// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';

//=5===================================================================
// Gebruik een for-loop om de getallen 2, 4, 6, 8 en 10 te tonen.
// Gebruik daarna een foreach om alle waarden uit onderstaande
// array te tonen, telkens gevolgd door een spatie.
//=================================================================/5=
$kleuren = ["rood", "groen", "blauw"];

for ($i=2; $i <= 10 ; $i +=2) { 
	echo $i . '<br>';
}

foreach ($kleuren as $kleur) {
	echo $kleur . ' ';
}

// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';

//=6===================================================================
// Schrijf een functie berekenPrijs() die de totale prijs berekent
// Aan het einde stuurt deze met return de prijs terug.
// De functie ontvangt volgende data:
// - een prijs 
// - een aantal (fallback 1)
//
// Roep de functie tweemaal op:
// - met prijs 12 en aantal 4
// - met enkel prijs 9
//=================================================================/5=
function berekenPrijs($prijs, $aantal = 1){
	return $prijs * $aantal;
}

echo berekenPrijs(12,4) . '<br>';
echo berekenPrijs(9) . '<br>';

// om mooi te laten tonen in de browser
echo '<br>' . '----------------------------------------' . '<br>';


//=7===================================================================
// Met behulp van String functions;
// - Verwijder de spaties vooraan en achteraan.
// - Toon de tekst volledig in kleine letters.
// - Toon het aantal tekens van de tekst ZONDER de extra spaties.
// - Vervang "PHP" door "programmeren" en toon het resultaat.
//=================================================================/4=
$zin = "  Welkom bij PHP!  ";

// weet ik niet.

//=8===================================================================
// Leg het verschil uit tussen GET en POST. 
// Toon hoe je de data kan ophalen en hoe je GET manueel kan meesturen.
//=================================================================/4=

// GET = gegevens staan in de URL
// POST = gegevens staan niet in de URL

// weet ik niet.