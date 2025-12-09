import { ComponentFixture, TestBed } from '@angular/core/testing';

import { RechercheProspectsComponent } from './recherche-prospects.component';

describe('RechercheProspectsComponent', () => {
  let component: RechercheProspectsComponent;
  let fixture: ComponentFixture<RechercheProspectsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [RechercheProspectsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(RechercheProspectsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
