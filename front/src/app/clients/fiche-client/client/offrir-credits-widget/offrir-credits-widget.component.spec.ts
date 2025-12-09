import { ComponentFixture, TestBed } from '@angular/core/testing';

import { OffrirCreditsWidgetComponent } from './offrir-credits-widget.component';

describe('OffrirCreditsWidgetComponent', () => {
  let component: OffrirCreditsWidgetComponent;
  let fixture: ComponentFixture<OffrirCreditsWidgetComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [OffrirCreditsWidgetComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(OffrirCreditsWidgetComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
