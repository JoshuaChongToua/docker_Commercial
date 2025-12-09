import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FicheEtudeComponent } from './fiche-etude.component';

describe('FicheEtudeComponent', () => {
  let component: FicheEtudeComponent;
  let fixture: ComponentFixture<FicheEtudeComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FicheEtudeComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FicheEtudeComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
