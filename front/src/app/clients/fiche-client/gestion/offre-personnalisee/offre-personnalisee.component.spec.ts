import { ComponentFixture, TestBed } from '@angular/core/testing';

import { OffrePersonnaliseeComponent } from './offre-personnalisee.component';

describe('OffrePersonnaliseeComponent', () => {
  let component: OffrePersonnaliseeComponent;
  let fixture: ComponentFixture<OffrePersonnaliseeComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [OffrePersonnaliseeComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(OffrePersonnaliseeComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
