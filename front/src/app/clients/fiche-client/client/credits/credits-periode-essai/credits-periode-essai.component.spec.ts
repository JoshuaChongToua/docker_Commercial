import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreditsPeriodeEssaiComponent } from './credits-periode-essai.component';

describe('CreditsPeriodeEssaiComponent', () => {
  let component: CreditsPeriodeEssaiComponent;
  let fixture: ComponentFixture<CreditsPeriodeEssaiComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreditsPeriodeEssaiComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreditsPeriodeEssaiComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
