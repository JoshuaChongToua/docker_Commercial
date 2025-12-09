import { ComponentFixture, TestBed } from '@angular/core/testing';

import { OffrirCreditsComponent } from './offrir-credits.component';

describe('OffrirCreditsComponent', () => {
  let component: OffrirCreditsComponent;
  let fixture: ComponentFixture<OffrirCreditsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [OffrirCreditsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(OffrirCreditsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
