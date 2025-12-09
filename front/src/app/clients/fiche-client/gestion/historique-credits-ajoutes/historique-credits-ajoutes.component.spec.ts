import { ComponentFixture, TestBed } from '@angular/core/testing';

import { HistoriqueCreditsAjoutesComponent } from './historique-credits-ajoutes.component';

describe('HistoriqueCreditsAjoutesComponent', () => {
  let component: HistoriqueCreditsAjoutesComponent;
  let fixture: ComponentFixture<HistoriqueCreditsAjoutesComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [HistoriqueCreditsAjoutesComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(HistoriqueCreditsAjoutesComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
