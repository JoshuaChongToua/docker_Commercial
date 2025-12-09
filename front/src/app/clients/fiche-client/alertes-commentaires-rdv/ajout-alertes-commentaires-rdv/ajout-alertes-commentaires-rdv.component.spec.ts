import {ComponentFixture, TestBed} from '@angular/core/testing';
import {AjoutAlertesCommentairesRdvComponent} from "./ajout-alertes-commentaires-rdv.component";


describe('DialogComponent', () => {
    let component: AjoutAlertesCommentairesRdvComponent;
    let fixture: ComponentFixture<AjoutAlertesCommentairesRdvComponent>;

    beforeEach(async () => {
        await TestBed.configureTestingModule({
            imports: []
        })
            .compileComponents();

        fixture = TestBed.createComponent(AjoutAlertesCommentairesRdvComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
