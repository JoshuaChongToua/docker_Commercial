import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreationAbonnementComponent } from './creation-abonnement.component';

describe('CreationAbonnementComponent', () => {
  let component: CreationAbonnementComponent;
  let fixture: ComponentFixture<CreationAbonnementComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreationAbonnementComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreationAbonnementComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
