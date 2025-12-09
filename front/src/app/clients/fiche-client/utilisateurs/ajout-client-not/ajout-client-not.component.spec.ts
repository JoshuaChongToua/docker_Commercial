import { ComponentFixture, TestBed } from '@angular/core/testing';

import { AjoutClientNotComponent } from './ajout-client-not.component';

describe('AjoutClientNotComponent', () => {
  let component: AjoutClientNotComponent;
  let fixture: ComponentFixture<AjoutClientNotComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [AjoutClientNotComponent]
    })
    .compileComponents();

    fixture = TestBed.createComponent(AjoutClientNotComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
