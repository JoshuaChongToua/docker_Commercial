import { ComponentFixture, TestBed } from '@angular/core/testing';

import { EtatTransfertComponent } from './etat-transfert.component';

describe('EtatTransfertComponent', () => {
  let component: EtatTransfertComponent;
  let fixture: ComponentFixture<EtatTransfertComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [EtatTransfertComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(EtatTransfertComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
