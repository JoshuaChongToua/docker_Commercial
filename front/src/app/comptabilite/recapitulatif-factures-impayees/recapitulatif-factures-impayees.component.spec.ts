import { ComponentFixture, TestBed } from '@angular/core/testing';

import { RecapitulatifFacturesImpayeesComponent } from './recapitulatif-factures-impayees.component';

describe('RecapitulatifFacturesImpayeesComponent', () => {
  let component: RecapitulatifFacturesImpayeesComponent;
  let fixture: ComponentFixture<RecapitulatifFacturesImpayeesComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [RecapitulatifFacturesImpayeesComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(RecapitulatifFacturesImpayeesComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
