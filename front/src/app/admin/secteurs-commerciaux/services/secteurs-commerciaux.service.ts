import {Injectable, signal, WritableSignal} from '@angular/core';
import {HttpClient, HttpErrorResponse} from "@angular/common/http";
import {BehaviorSubject} from "rxjs";
import {environment} from "../../../../environment/environment";
import {FormBuilder, FormGroup} from "@angular/forms";
import {ToolsService} from "../../../shared/services/tools/tools.service";
import {MatDialog} from "@angular/material/dialog";
import {GestionUtilisateursService} from "../../gestion-utilisateurs/services/gestion-utilisateurs.service";

@Injectable({
    providedIn: 'root'
})
export class SecteursCommerciauxService {

    constructor(private http: HttpClient, private fb: FormBuilder, private gestionUtilisateurService: GestionUtilisateursService, private toolsService: ToolsService, private dialog: MatDialog) {
    }

    private _listeSecteurs$: BehaviorSubject<any> = new BehaviorSubject([]);

    sendingListeDepartementLoading: WritableSignal<boolean> = signal(false)

    departementForm: FormGroup = this.fb.group({
        "01": [false],
        "02": [false],
        "03": [false],
        "04": [false],
        "05": [false],
        "06": [false],
        "07": [false],
        "08": [false],
        "09": [false],
        "10": [false],
        "11": [false],
        "12": [false],
        "13": [false],
        "14": [false],
        "15": [false],
        "16": [false],
        "17": [false],
        "18": [false],
        "19": [false],
        "2A": [false],
        "2B": [false],
        "21": [false],
        "22": [false],
        "23": [false],
        "24": [false],
        "25": [false],
        "26": [false],
        "27": [false],
        "28": [false],
        "29": [false],
        "30": [false],
        "31": [false],
        "32": [false],
        "33": [false],
        "34": [false],
        "35": [false],
        "36": [false],
        "37": [false],
        "38": [false],
        "39": [false],
        "40": [false],
        "41": [false],
        "42": [false],
        "43": [false],
        "44": [false],
        "45": [false],
        "46": [false],
        "47": [false],
        "48": [false],
        "49": [false],
        "50": [false],
        "51": [false],
        "52": [false],
        "53": [false],
        "54": [false],
        "55": [false],
        "56": [false],
        "57": [false],
        "58": [false],
        "59": [false],
        "60": [false],
        "61": [false],
        "62": [false],
        "63": [false],
        "64": [false],
        "65": [false],
        "66": [false],
        "67": [false],
        "68": [false],
        "69": [false],
        "70": [false],
        "71": [false],
        "72": [false],
        "73": [false],
        "74": [false],
        "75": [false],
        "76": [false],
        "77": [false],
        "78": [false],
        "79": [false],
        "80": [false],
        "81": [false],
        "82": [false],
        "83": [false],
        "84": [false],
        "85": [false],
        "86": [false],
        "87": [false],
        "88": [false],
        "89": [false],
        "90": [false],
        "91": [false],
        "92": [false],
        "93": [false],
        "94": [false],
        "95": [false],
        "971": [false],
        "972": [false],
        "973": [false],
        "974": [false],
        "976": [false],
    })

    get listeSecteur$() {
        return this._listeSecteurs$.asObservable();
    }


    getSecteurs() {
        this.http.get(environment.apiURL + '/api/listeSecteurs').subscribe({
            next: response => {
                this._listeSecteurs$.next(response);
            },
            error: error => {
                console.log(error.message);
            }
        })
    }

    sendListeDepartements(userId: number) {
        this.sendingListeDepartementLoading.set(true);
        this.http.post(environment.apiURL + '/api/attributionDepartements/' + userId, this.departementForm.value).subscribe({
            next: (response) => {
                this.sendingListeDepartementLoading.set(false);
                this.gestionUtilisateurService.getListeUtilisateurs()
                this.toolsService.openSnackBar('success', 'Attribution prise en compte')
                this.dialog.closeAll()
            },
            error: (error: HttpErrorResponse) => {
                this.sendingListeDepartementLoading.set(false);
                this.toolsService.openSnackBar('success', error.message)

            }
        })
    }
}
