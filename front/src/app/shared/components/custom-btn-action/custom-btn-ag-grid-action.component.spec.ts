import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CustomBtnActionComponent } from './custom-btn-ag-grid-action.component';

describe('CustomBtnActionComponent', () => {
  let component: CustomBtnActionComponent;
  let fixture: ComponentFixture<CustomBtnActionComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CustomBtnActionComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(CustomBtnActionComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
