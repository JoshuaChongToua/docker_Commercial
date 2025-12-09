import { Injectable, signal, WritableSignal } from '@angular/core';
import { environment } from '../../../../../environment/environment';
import { HttpClient } from '@angular/common/http';
import { ToolsService } from '../../../../shared/services/tools/tools.service';

@Injectable({
  providedIn: 'root'
})
export class FactureService {

  constructor(private http: HttpClient, private toolService : ToolsService) {}

  loadingUrbaFacturesDownload: WritableSignal<boolean> = signal(false)

  downloadFacture(data: { etudeId: number, factureId: number }) {
      this.http.post(environment.apiNotURL + '/commercial/downloadFactureById', data, { responseType: 'blob' }).subscribe(this.subscribeOnDownload('facture_', data.factureId))
  }

  subscribeOnDownload(docName: string, docId: number) {
      this.loadingUrbaFacturesDownload.set(true)
        return {
            next: (res: Blob) => {
                const fileUrl = window.URL.createObjectURL(res);
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = `${docName}${docId}.pdf`;
                link.click();
                window.URL.revokeObjectURL(fileUrl);
                link.remove();

                this.loadingUrbaFacturesDownload.set(false)
                this.toolService.openSnackBar('success','Document téléchargé.');
            },
            error: (e: Error) => {
                this.loadingUrbaFacturesDownload.set(false)
                this.toolService.openSnackBar('error','Une erreur est survenue. Le fichier n\'est pas disponible!');
            }
      };
  }

}
