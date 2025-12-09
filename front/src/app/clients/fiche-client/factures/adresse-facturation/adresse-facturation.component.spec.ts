import { ComponentFixture, TestBed } from '@angular/core/testing';

import { AdresseFacturationComponent } from './adresse-facturation.component';

describe('AdresseFacturationComponent', () => {
  let component: AdresseFacturationComponent;
  let fixture: ComponentFixture<AdresseFacturationComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [AdresseFacturationComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(AdresseFacturationComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
