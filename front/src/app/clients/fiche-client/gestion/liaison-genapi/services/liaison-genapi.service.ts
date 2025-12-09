import { HttpClient } from '@angular/common/http';
import { Injectable, signal, WritableSignal } from '@angular/core';
import { FormBuilder, FormControl, FormGroup, Validators } from '@angular/forms';
import { environment } from '../../../../../../environment/environment';
import { ToolsService } from '../../../../../shared/services/tools/tools.service';

@Injectable({
  providedIn: 'root'
})
export class LiaisonGenapiService {

  constructor(private fb: FormBuilder, private http: HttpClient, private toolsService: ToolsService) { }

  loadingSendingLiaisonGenapiForm: WritableSignal<boolean> = signal(false)
  tenant_id = new FormControl( '', [Validators.required, Validators.pattern('^[0-9]+$')])
 
  liaisonGenapiForm: FormGroup = this.fb.group({
    tenant_id: this.tenant_id,
   
  })

  sendLiaisonGenapi(clientId: any) {
    this.loadingSendingLiaisonGenapiForm.set(true)
   
    this.http.post(environment.apiNotURL + '/commercial/liaisonCompteGenapi/'+ clientId, this.liaisonGenapiForm.value).subscribe({
      next:(res:any)=>{
         this.loadingSendingLiaisonGenapiForm.set(false)
          if (res.success) {
                    this.toolsService.openSnackBar('success', res.message)

                } else {
                    this.toolsService.openSnackBar('error', res.message)

                }
      },
      error:(err: Error) => {
          this.loadingSendingLiaisonGenapiForm.set(false)
           this.toolsService.openSnackBar('error',err.message)
      }
    })
  }

}
