import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ComptesEtudeComponent } from './comptes-etude.component';

describe('ComptesEtudeComponent', () => {
  let component: ComptesEtudeComponent;
  let fixture: ComponentFixture<ComptesEtudeComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ComptesEtudeComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ComptesEtudeComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
