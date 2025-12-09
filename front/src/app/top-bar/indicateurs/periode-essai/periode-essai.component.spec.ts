import { ComponentFixture, TestBed } from '@angular/core/testing';

import { PeriodeEssaiComponent } from './periode-essai.component';

describe('PeriodeEssaiComponent', () => {
  let component: PeriodeEssaiComponent;
  let fixture: ComponentFixture<PeriodeEssaiComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [PeriodeEssaiComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(PeriodeEssaiComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
