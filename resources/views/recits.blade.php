<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Récits utilisateur</title>
</head>

<body>
    <nav>
        <a href="{{ route('joueurs.index') }}">Joueurs</a>
        <a href="{{ route('joueurs.create') }}">Créer un compte</a>
        <a href="{{ route('recits') }}">Récits</a>
    </nav>

    <h1>Récits utilisateur (user stories)</h1>

    <ol>
        <li>
            En tant qu'utilisateur, je veux pouvoir jouer aux échecs contre l'ordinateur pour m'améliorer sans avoir besoin d'un adversaire humain.
            <ul>
                <li>Une partie peut être lancée contre le bot depuis la page de jeu.</li>
                <li>Seuls les coups légaux sont acceptés.</li>
                <li>La partie se termine par un échec et mat, une nulle ou un abandon, et le résultat est enregistré.</li>
            </ul>
        </li>
        <li>
            <strong>Complété</strong> - En tant qu'utilisateur, je veux pouvoir créer un compte pour accumuler mon ELO et le conserver entre les sessions.
            <ul>
                <li>Le nom d'utilisateur et le courriel sont obligatoires et uniques.</li>
                <li>Le mot de passe est conservé uniquement sous forme hachée.</li>
                <li>Un nouveau compte commence avec un ELO de 1200.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux pouvoir me connecter à mon compte pour retrouver mon ELO et mon historique de parties.
            <ul>
                <li>Un identifiant ou un mot de passe invalide affiche un message d'erreur, sans préciser lequel est faux.</li>
                <li>Une connexion réussie ouvre une session et redirige vers l'accueil.</li>
                <li>L'utilisateur connecté peut se déconnecter.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux pouvoir modifier mon profil pour corriger mon nom d'utilisateur et mon courriel sans créer un nouveau compte.
            <ul>
                <li>Le formulaire est prérempli avec les valeurs actuelles.</li>
                <li>Le nom d'utilisateur et le courriel restent uniques après la modification.</li>
                <li>Seul le propriétaire du profil peut le modifier.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux pouvoir choisir la difficulté du bot pour m'entraîner à mon niveau et progresser graduellement.
            <ul>
                <li>Plusieurs niveaux de difficulté sont proposés avant la partie.</li>
                <li>Le niveau choisi détermine l'ELO du bot pour la partie.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux que mon ELO soit calculé automatiquement après chaque partie pour avoir une mesure objective de mon niveau.
            <ul>
                <li>L'ELO est mis à jour selon le résultat et l'ELO du bot.</li>
                <li>L'ELO avant et après la partie est enregistré dans l'historique.</li>
            </ul>
        </li>
        <li>
            <strong>Complété</strong> - En tant qu'utilisateur, je veux pouvoir voir le classement général des joueurs pour savoir où je me situe sur la plateforme.
            <ul>
                <li>Le classement affiche les 10 meilleurs joueurs, triés par ELO décroissant.</li>
                <li>Chaque nom mène au profil du joueur.</li>
            </ul>
        </li>
        <li>
            <strong>Complété</strong> - En tant qu'utilisateur, je veux pouvoir voir mon profil pour suivre mon évolution ELO et mes statistiques personnelles.
            <ul>
                <li>Le profil affiche l'ELO actuel et son évolution.</li>
                <li>Le profil affiche le nombre de parties jouées.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux pouvoir voir le profil des autres utilisateurs pour consulter leur ELO et leurs statistiques.
            <ul>
                <li>Le profil d'un autre joueur est accessible sans pouvoir le modifier.</li>
                <li>Un joueur inexistant affiche une erreur 404.</li>
            </ul>
        </li>
        <li>
            En tant qu'utilisateur, je veux pouvoir voir l'historique de mes parties pour analyser mes performances et identifier mes erreurs.
            <ul>
                <li>Les parties sont listées de la plus récente à la plus ancienne.</li>
                <li>Chaque partie indique l'adversaire, la date et le résultat.</li>
            </ul>
        </li>
        <li>
            <strong>Complété</strong> - En tant qu'utilisateur, je veux pouvoir supprimer un compte pour retirer un joueur qui n'a jamais joué.
            <ul>
                <li>La suppression se fait par un formulaire (méthode DELETE), jamais par un lien GET.</li>
                <li>Un joueur ayant des parties ne peut pas être supprimé, afin de conserver l'historique de ses adversaires.</li>
                <li>Un message confirme la suppression ou explique le refus.</li>
            </ul>
        </li>
    </ol>
</body>

</html>