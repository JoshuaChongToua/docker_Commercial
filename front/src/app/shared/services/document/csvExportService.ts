import { Injectable } from '@angular/core';

@Injectable({ providedIn: 'root' })
export class CsvExportService {
    /**
     * Exporte un fichier CSV.
     * @param headers Liste des colonnes à afficher { key: string, label: string }
     * @param data Les données à afficher
     * @param filename Nom du fichier (par défaut: export.csv)
     */
    exportCSV(headers: { key: string, label: string }[], data: any[], filename = 'export.csv') {
        const separator = ';';

        // En-têtes
        const headerRow = headers.map(h => h.label).join(separator);

        // Données
        const dataRows = data.map(row =>
            headers.map(h => {
                const cell = row[h.key] ?? '';
                // Supprimer les retours à la ligne et les points-virgules éventuels
                const safe = String(cell).replace(/\r?\n|\r/g, ' ').replace(/;/g, ',');
                return `"${safe}"`;
            }).join(separator)
        );

        // Ajout du BOM pour l'encodage UTF-8 correct dans Excel
        const csvContent = '\uFEFF' + [headerRow, ...dataRows].join('\n');

        // Blob et téléchargement
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}
