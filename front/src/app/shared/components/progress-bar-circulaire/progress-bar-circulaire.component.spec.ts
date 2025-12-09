import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ProgressBarCirculaireComponent } from './progress-bar-circulaire.component';

describe('ProgressBarCirculaireComponent', () => {
  let component: ProgressBarCirculaireComponent;
  let fixture: ComponentFixture<ProgressBarCirculaireComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ProgressBarCirculaireComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ProgressBarCirculaireComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
