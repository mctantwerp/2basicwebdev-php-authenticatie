<?php
// De startpagina stuurt door. Niet ingelogd? Dan stuurt de guard van het dashboard je naar de login.
header('Location: dashboard.php');
exit;
