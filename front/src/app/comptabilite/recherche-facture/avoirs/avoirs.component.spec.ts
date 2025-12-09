import { ComponentFixture, TestBed } from '@angular/core/testing';

import { AvoirsComponent } from './avoirs.component';

describe('AvoirsComponent', () => {
  let component: AvoirsComponent;
  let fixture: ComponentFixture<AvoirsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [AvoirsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(AvoirsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
