import { Injectable } from '@angular/core';
import {UiService} from "../ui/ui.service";

@Injectable({
  providedIn: 'root'
})
export class DownloadService {

  constructor(private uiService: UiService) { }

    download(response:any, cle: string) {
        if (response[0].FILE === 'COMPLET' && response[0].URL) {
            const fileUrl = response[0].URL;
            const file_extension = fileUrl.match(/\.[0-9a-z]+$/i)?.[0] || '';
            const filename = `ERP-${cle}-${new Date().toISOString().replace(/[-T:.Z]/g, '')}${file_extension}`;
            const link = document.createElement('a');
            link.href = fileUrl;
            link.download = filename;
            link.click();

            this.uiService.message('Téléchargement du fichier lancé', 'Fermer', {
                duration: 4000,
                horizontalPosition: 'center',
                verticalPosition: 'top',
                panelClass: 'success'
            });
        } else {
            this.uiService.message('Aucun fichier "COMPLET" trouvé.', 'Fermer', {
                duration: 4000,
                horizontalPosition: 'center',
                verticalPosition: 'top',
                panelClass: 'error'
            });
        }

    }

    downloadDemandeUrba(blob: Blob, cle: string) {
        if (blob && blob.type === 'application/pdf' && blob.size > 0) {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            const filename = `Demande-urbanisme-${cle}.pdf`;

            a.href = url;
            a.download = filename;
            a.click();
            window.URL.revokeObjectURL(url);

            this.uiService.message('Téléchargement du fichier lancé.', 'Fermer', {
                duration: 4000,
                horizontalPosition: 'center',
                verticalPosition: 'top',
                panelClass: 'success'
            });
        } else {
            this.uiService.message('Erreur : fichier vide ou invalide.', 'Fermer', {
                duration: 4000,
                horizontalPosition: 'center',
                verticalPosition: 'top',
                panelClass: 'error'
            });
        }
    }

    downloadContent(response: any, url: string, filename: string) {
        if (!response) {
            this.uiService.message('Aucune donnée à télécharger.', 'Fermer', {
                duration: 4000,
                horizontalPosition: 'center',
                verticalPosition: 'top',
                panelClass: 'error'
            });
            return;
        }

        let blob: Blob;

        if (response instanceof Blob) {
            blob = response;
        } else if (typeof response === 'object') {
            blob = new Blob([JSON.stringify(response, null, 2)], { type: 'application/json' });
        } else {
            blob = new Blob([response], { type: 'text/plain' });
        }

        const fileExtension = url.match(/\.[0-9a-z]+$/i)?.[0] || '';
        const timestamp = new Date().toISOString().replace(/[-T:.Z]/g, '');
        const fullFilename = `${filename}-${timestamp}${fileExtension || '.txt'}`;

        const blobUrl = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = blobUrl;
        link.download = fullFilename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(blobUrl);

        this.uiService.message('Téléchargement du fichier lancé.', 'Fermer', {
            duration: 4000,
            horizontalPosition: 'center',
            verticalPosition: 'top',
            panelClass: 'success'
        });
    }

}
