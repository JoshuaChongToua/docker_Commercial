import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient, HttpErrorResponse} from "@angular/common/http";
import {BehaviorSubject} from "rxjs";
import {environment} from "../../../../environment/environment";
import {UserCommercial} from "../../../shared/interfaces/userCommercial.interface";
import {ToolsService} from "../../../shared/services/tools/tools.service";
import {FormBuilder, FormGroup, Validators} from "@angular/forms";
import {MatDialog} from "@angular/material/dialog";

@Injectable({
    providedIn: 'root'
})
export class GestionUtilisateursService {


    constructor(private http: HttpClient, private fb: FormBuilder, private toolsService: ToolsService, private dialog: MatDialog) {
    }

    private _listeUtilisateurs$: BehaviorSubject<any> = new BehaviorSubject([]);
    get listeUtilisateurs$() {
        return this._listeUtilisateurs$.asObservable();
    };

    loaderSendingLinkToUserCommercial: WritableSignal<{ id: any, etat: boolean }> = signal({id: null, etat: false})
    successSentLinkToUserCommercial: WritableSignal<{ id: any, etat: boolean }> = signal({id: null, etat: false})
    sendingCreationLoading: WritableSignal<boolean> = signal(false);


    createUtilisateurForm: FormGroup = this.fb.group({
        email: [null, [Validators.required, Validators.pattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$')]],
        prenom: [null, [Validators.required]],
        nom: [null, [Validators.required]],
        roles: [null, [Validators.required]],
    })

    editUtilisateurForm: FormGroup = this.fb.group({
        email: [null, [Validators.required, Validators.pattern('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$')]],
        prenom: [null, [Validators.required]],
        nom: [null, [Validators.required]],
        roles: [null, [Validators.required]],
    })

    sendingEditFormLoader: WritableSignal<boolean> = signal(false)


    getListeUtilisateurs() {
        this.http.get<UserCommercial[]>(environment.apiURL + '/api/getAllCommerciaux').subscribe({
            next: (result: UserCommercial[]) => {
                this._listeUtilisateurs$.next(result);
            },
            error: (error: Error) => {
                console.log(error.message);
            }
        })
    }

    bloquerDebloquerUtilisateur(idUser: number) {
        this.http.get(environment.apiURL + '/api/bloquerDebloquerUtilisateur/' + idUser).subscribe({
            next: (v: any) => {
                this.toolsService.openSnackBar('success', 'Opération réalisée avec succès')
            },
            error: (error: Error) => {
                this.toolsService.openSnackBar('error', 'Une erreur est survenue')
            }
        })
    }

    sendEditionUtilisateurCommercial(idUser: number) {
        this.sendingEditFormLoader.set(true)
        this.http.post(environment.apiURL + '/api/editUtilisateurCommercial/' + idUser, this.editUtilisateurForm.value).subscribe({
            next: (v: any) => {
                this.sendingEditFormLoader.set(false);
                this.getListeUtilisateurs()
                this.dialog.closeAll();
                this.toolsService.openSnackBar('success', 'Modification réalisée avec succès');

            },
            error: (error: Error) => {
                this.sendingEditFormLoader.set(false);
                this.toolsService.openSnackBar('error', 'Une erreur est survenue');
                console.log(error.message);
            }
        })
    }

    sendLienreinitialisionPasswordUser(idUser: number) {
        this.loaderSendingLinkToUserCommercial.set({id: idUser, etat: true})
        this.http.get(environment.apiURL + '/api/reset-password/' + idUser).subscribe({
            next: (v: any) => {
                this.loaderSendingLinkToUserCommercial.set({id: idUser, etat: false})
                console.log(v);
                this.successSentLinkToUserCommercial.set({id: idUser, etat: true})
                setTimeout(() => {
                    this.successSentLinkToUserCommercial.set({id: idUser, etat: false})
                }, 3000)
            },
            error: (error: Error) => {
                console.log(error.message);
            }
        })
    }

    sendCreationFormUtilisateur() {
        this.sendingCreationLoading.set(true)
        this.http.post(environment.apiURL + '/api/creationUtilisateurCommercial', this.createUtilisateurForm.value).subscribe({
            next: (v: any) => {
                this.sendingCreationLoading.set(false)
                this.dialog.closeAll()
                this.toolsService.openSnackBar('success', 'Un lien a été envoyé au nouvel utilisateur pour initialiser son mot de passe')
            },
            error: (e: HttpErrorResponse) => {
                this.sendingCreationLoading.set(false)
                this.toolsService.openSnackBar('error', e.message);
            }
        })
    }
}
