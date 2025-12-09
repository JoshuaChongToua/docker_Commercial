import { ComponentFixture, TestBed } from '@angular/core/testing';

import { SecteursCommerciauxComponent } from './secteurs-commerciaux.component';

describe('SecteursCommerciauxComponent', () => {
  let component: SecteursCommerciauxComponent;
  let fixture: ComponentFixture<SecteursCommerciauxComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [SecteursCommerciauxComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(SecteursCommerciauxComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
