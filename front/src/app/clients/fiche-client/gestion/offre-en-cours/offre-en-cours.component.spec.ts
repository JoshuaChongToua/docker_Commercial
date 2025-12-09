import { ComponentFixture, TestBed } from '@angular/core/testing';

import { OffreEnCoursComponent } from './offre-en-cours.component';

describe('OffreEnCoursComponent', () => {
  let component: OffreEnCoursComponent;
  let fixture: ComponentFixture<OffreEnCoursComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [OffreEnCoursComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(OffreEnCoursComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
