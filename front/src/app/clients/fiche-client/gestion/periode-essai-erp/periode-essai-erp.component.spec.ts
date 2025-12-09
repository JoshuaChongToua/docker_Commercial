import { ComponentFixture, TestBed } from '@angular/core/testing';

import { PeriodeEssaiErpComponent } from './periode-essai-erp.component';

describe('PeriodeEssaiErpComponent', () => {
  let component: PeriodeEssaiErpComponent;
  let fixture: ComponentFixture<PeriodeEssaiErpComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [PeriodeEssaiErpComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(PeriodeEssaiErpComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
