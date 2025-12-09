import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreditsPackComponent } from './credits-pack.component';

describe('CreditsPackComponent', () => {
  let component: CreditsPackComponent;
  let fixture: ComponentFixture<CreditsPackComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreditsPackComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreditsPackComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
