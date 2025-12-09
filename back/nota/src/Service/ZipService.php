<?php

namespace App\Service;

use ZipArchive;

class ZipService
{
    /**
     * Crée un fichier zip à partir d'une liste de fichiers.
     *
     * @param array $files Tableau contenant les fichiers à inclure dans le zip. Chaque élément doit inclure
     *                     les clés 'path' (chemin complet du fichier) et 'name' (nom à utiliser dans le zip).
     * @param string $zipFilePath Chemin complet où le fichier zip sera créé.
     *
     * @throws \Exception Si le fichier zip ne peut pas être créé.
     */
    public function createZip(array $files, string $zipFilePath): void
    {
        $zip = new ZipArchive();

        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Cannot create zip file');
        }

        foreach ($files as $file) {
            $zip->addFile($file['path'], $file['name']);
        }

        $zip->close();
    }
}