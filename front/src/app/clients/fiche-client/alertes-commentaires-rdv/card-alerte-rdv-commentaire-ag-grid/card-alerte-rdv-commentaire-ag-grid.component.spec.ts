import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CardAlerteRdvCommentaireAgGridComponent } from './card-alerte-rdv-commentaire-ag-grid.component';

describe('CardAlerteRdvCommentaireAgGridComponent', () => {
  let component: CardAlerteRdvCommentaireAgGridComponent;
  let fixture: ComponentFixture<CardAlerteRdvCommentaireAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CardAlerteRdvCommentaireAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CardAlerteRdvCommentaireAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
