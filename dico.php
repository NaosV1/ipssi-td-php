<?php
$dico = [
    "chat" => "cat",
    "chien" => "dog",
    "maison" => "house",
    "voiture" => "car",
    "arbre" => "tree",
    "soleil" => "sun",
    "lune" => "moon",
    "mer" => "sea",
    "montagne" => "mountain",
    "ordinateur" => "computer",
    "telephone" => "phone",
    "table" => "table",
    "chaise" => "chair",
    "porte" => "door",
    "fenetre" => "window",
    "livre" => "book",
    "stylo" => "pen",
    "ville" => "city",
    "pays" => "country",
    "ecole" => "school",
    "ami" => "friend",
    "famille" => "family",
    "professeur" => "teacher",
    "eleve" => "student",
    "travail" => "work",
    "argent" => "money",
    "eau" => "water",
    "feu" => "fire",
    "terre" => "earth",
    "vent" => "wind",
    "rouge" => "red",
    "bleu" => "blue",
    "vert" => "green",
    "noir" => "black",
    "blanc" => "white",
    "beau" => "beautiful",
    "rapide" => "fast",
    "lent" => "slow",
    "fort" => "strong",
    "faible" => "weak",
    "grand" => "tall",
    "petit" => "small",
    "froid" => "cold",
    "chaud" => "hot",
    "manger" => "eat",
    "boire" => "drink",
    "marcher" => "walk",
    "parler" => "talk",
    "dormir" => "sleep"
];

function getDictionary()
{
    global $dico;
    return $dico;
}

function normalizeWord($word)
{
    // Convertir en minuscules et supprimer les espaces avant/après
    return trim(strtolower($word));
}

function getKnownWords($direction)
{
    $dictionary = getDictionary();

    if ($direction === 'toEnglish') {
        // Retourne les clés (mots français)
        return array_keys($dictionary);
    } elseif ($direction === 'toFrench') {
        // Retourne les valeurs (mots anglais)
        return array_values($dictionary);
    }

    return [];
}

function translate($word, $direction)
{
    $dictionary = getDictionary();
    $normalizedWord = normalizeWord($word);

    if ($direction === 'toEnglish') {
        // Traduction français vers anglais
        return $dictionary[$normalizedWord] ?? null;
    } elseif ($direction === 'toFrench') {
        // Traduction anglais vers français
        // Inverser le dictionnaire pour chercher par valeur
        $reversedDictionary = array_flip($dictionary);
        return $reversedDictionary[$normalizedWord] ?? null;
    }

    return null;
}

$result = null;
$error = null;
$word = null;
$direction = null;
$originalWord = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $word = $_POST['word'] ?? '';
    $direction = $_POST['direction'] ?? '';
    $originalWord = $word;

    // Validation des données
    if (empty($word)) {
        $error = "Erreur : Vous devez saisir un mot à traduire.";
    } elseif (empty($direction)) {
        $error = "Erreur : Vous devez choisir un sens de traduction.";
    } elseif ($direction !== 'toEnglish' && $direction !== 'toFrench') {
        $error = "Erreur : Sens de traduction invalide.";
    } else {
        // Traduire le mot
        $translation = translate($word, $direction);

        if ($translation !== null) {
            $result = [
                'original' => $originalWord,
                'normalized' => normalizeWord($word),
                'translation' => $translation,
                'direction' => $direction
            ];
        } else {
            $error = "Mot inconnu dans le dictionnaire.";
        }
    }
}

// Inclure le template PHTML
include 'template.phtml';