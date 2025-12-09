import {Component, ElementRef, OnInit, ViewChild, WritableSignal} from '@angular/core';
import {MatStep, MatStepper, MatStepperNext, MatStepperPrevious} from "@angular/material/stepper";
import {MAT_RIPPLE_GLOBAL_OPTIONS} from "@angular/material/core";
import {DatePipe, NgClass} from "@angular/common";
import {ToolsService} from "../../shared/services/tools/tools.service";
import {FormControl} from "@angular/forms";
import {MatDialog} from "@angular/material/dialog";
import {PreviewComponent} from "./preview/preview.component";
import {ImporterProspectsService} from "./services/importer-prospects.service";
import {RecapitulatifImportComponent} from "./recapitulatif-import/recapitulatif-import.component";

@Component({
    selector: 'app-importer-prospects',
    standalone: true,
    imports: [
        MatStepper,
        MatStep,
        MatStepperNext,
        MatStepperPrevious,
        NgClass,
        DatePipe,
    ],
    providers: [
        {
            provide: MAT_RIPPLE_GLOBAL_OPTIONS,
            useValue: {disabled: true}
        }
    ],
    templateUrl: './importer-prospects.component.html',
    styleUrl: './importer-prospects.component.sass'
})
export class ImporterProspectsComponent implements OnInit {

    constructor(private importerProspectsService: ImporterProspectsService, private toolsService: ToolsService, private dialog: MatDialog) {
    }

    @ViewChild('file_input') fileInput!: ElementRef<HTMLInputElement>;
    fichierImportForm: FormData = this.importerProspectsService.fichierImportForm;
    tabPreview: WritableSignal<any> = this.importerProspectsService.tabPreview
    histoImportation: WritableSignal<any> = this.importerProspectsService.histoImportation;
    fileName: string = ''

    dropZoneHovered: boolean = false;

    ngOnInit() {
        this.importerProspectsService.getHistoriqueImportation()
    }

    handleFileInputChange(e: Event): void {
        const input = e.target as HTMLInputElement;
        const files = input.files;
        this.handleFiles(files);
    }

    dropHandler(e: DragEvent) {
        this.dropZoneHovered = false
        e.preventDefault()
        e.stopPropagation()
        const files = e.dataTransfer!.files;
        this.handleFiles(files);
    }

    dragOverHandler(e: DragEvent) {
        this.dropZoneHovered = true
        e.preventDefault()
        e.stopPropagation()
    }

    dragLeaveHandler(e: DragEvent) {
        this.dropZoneHovered = false
        e.preventDefault();
        e.stopPropagation();
    }

    handleFiles(files: FileList | null) {
        if (!this.checkExtension(files)) {
            this.toolsService.openSnackBar('error', 'le format du fichier est invalide')
        } else {
            this.fichierImportForm.append('file', files![0])
            this.fileName = files![0].name
        }
    }

    sendFileImportForPreview() {
        this.importerProspectsService.sendFileImportForPreview(this.fichierImportForm).subscribe({
            next: (data: any) => {
                this.tabPreview.set(data);
                this.dialog.open(PreviewComponent, {
                    data: this.tabPreview(),
                    maxHeight: '95vh'
                }).afterClosed().subscribe(confirm => {
                    if (confirm) {
                        this.sendDataToImportProspects(this.tabPreview());
                    }
                })

            },
            error: (e: Error) => {

            }
        })
    }

    sendDataToImportProspects(tabProspects: any) {
        this.importerProspectsService.sendDataToImportProspects(tabProspects).subscribe({
            next: (resumeImport) => {
                this.dialog.open(RecapitulatifImportComponent, {
                    data: resumeImport,
                    maxHeight: '95vh',
                }).afterClosed().subscribe(() => {
                    this.resetInputFile()
                })
                this.importerProspectsService.getHistoriqueImportation()
            },
            error: error => {
                console.log(error);
            }
        })
    }


    checkExtension(files: FileList | null) {
        if (!files) {
            return false
        }
        return files[0].name.split('.').pop() === 'xlsx';
    }

    resetInputFile() {
        if (this.fileInput) {
            this.fileInput.nativeElement.value = '';
        }
        this.fichierImportForm.delete('file')
        this.fileName = ''
    }
}
