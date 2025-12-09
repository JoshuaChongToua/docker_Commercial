import { ComponentFixture, TestBed } from '@angular/core/testing';

import { PeriodeEssaiUrbaComponent } from './periode-essai-urba.component';

describe('PeriodeEssaiUrbaComponent', () => {
  let component: PeriodeEssaiUrbaComponent;
  let fixture: ComponentFixture<PeriodeEssaiUrbaComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [PeriodeEssaiUrbaComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(PeriodeEssaiUrbaComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
