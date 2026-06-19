<?php


return [
    'title' => 'Tiffinking Installer',
    'next'  => 'Nächster Schritt',
    'welcome' => [
        'templateTitle' => 'Willkommen',
        'title'         => 'Tiffinking Installer',
        'message'       => 'Einfache Installation und Setup-Assistent.',
        'next'          => 'Anforderungen prüfen',
    ],
    'requirement' => [
        'templateTitle' => 'Schritt 1 | Serveranforderungen',
        'title'         => 'Serveranforderungen',
        'next'          => 'Berechtigungen prüfen',
        'version'       => 'Version',
        'required'      => 'erforderlich'
    ],
    'permission' => [
        'templateTitle'       => 'Schritt 2 | Berechtigungen',
        'title'               => 'Berechtigungen',
        'next'                => 'Lizenz einrichten',
        'permission_checking' => 'Berechtigungen werden geprüft'
    ],
    'license' => [
        'templateTitle'       => 'Schritt 3 | Lizenz',
        'title'               => 'Lizenz einrichten',
        'next'                => 'Website einrichten',
        'active_process'      => 'Aktiver Prozess',
        'label'               => [
            'license_key' => 'Lizenzschlüssel'
        ]
    ],
    'site'     => [
        'templateTitle' => 'Schritt 4 | Website einrichten',
        'title'         => 'Website einrichten',
        'next'          => 'Datenbank einrichten',
        'label'         => [
            'app_name' => 'App-Name',
            'app_url'  => 'App-URL',
        ]
    ],
    'database' => [
        'templateTitle' => 'Schritt 5 | Datenbank einrichten',
        'title'         => 'Datenbank einrichten',
        'next'          => 'Abschließende Einrichtung',
        'fail_message'  => 'Verbindung zur Datenbank konnte nicht hergestellt werden.',
        'label'         => [
            'database_connection' => 'Datenbankverbindung',
            'database_host'       => 'Datenbank-Host',
            'database_port'       => 'Datenbank-Port',
            'database_name'       => 'Datenbankname',
            'database_username'   => 'Datenbankbenutzername',
            'database_password'   => 'Datenbankpasswort',
        ]
    ],
    'final'    => [
        'templateTitle'   => 'Schritt 6 | Abschließende Einrichtung',
        'title'           => 'Abschließende Einrichtung',
        'success_message' => 'Anwendung wurde erfolgreich installiert.',
        'login_info'      => 'Login-Informationen',
        'email'           => 'E-Mail',
        'password'        => 'Passwort',
        'email_info'      => 'admin@example.com',
        'password_info'   => '123456',
        'next'            => 'Fertigstellen',
    ],
    'installed' => [
        'success_log_message' => 'Tiffinking Installer erfolgreich installiert am ',
        'update_log_message'  => 'Tiffinking Installer erfolgreich aktualisiert am ',
    ],
];
