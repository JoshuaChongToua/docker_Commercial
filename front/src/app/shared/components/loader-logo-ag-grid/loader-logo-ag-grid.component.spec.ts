import { ComponentFixture, TestBed } from '@angular/core/testing';

import { LoaderLogoAgGridComponent } from './loader-logo-ag-grid.component';

describe('LoaderLogoAgGridComponent', () => {
  let component: LoaderLogoAgGridComponent;
  let fixture: ComponentFixture<LoaderLogoAgGridComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [LoaderLogoAgGridComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(LoaderLogoAgGridComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
