import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreditsAbonnementComponent } from './credits-abonnement.component';

describe('CreditsAbonnementComponent', () => {
  let component: CreditsAbonnementComponent;
  let fixture: ComponentFixture<CreditsAbonnementComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreditsAbonnementComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreditsAbonnementComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
